<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminCsv
{
    /**
     * @param  iterable<array<int, scalar|null>>  $rows
     */
    public static function download(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(static function () use ($headers, $rows): void {
            $output = fopen('php://output', 'wb');

            if ($output === false) {
                throw new \RuntimeException('Unable to open the CSV output stream.');
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, $headers, ',', '"', '');

            foreach ($rows as $row) {
                fputcsv($output, array_map(self::escapeSpreadsheetFormula(...), $row), ',', '"', '');
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private static function escapeSpreadsheetFormula(mixed $value): mixed
    {
        if (is_string($value) && preg_match('/^[\s]*[=+\-@]/u', $value) === 1) {
            return "'".$value;
        }

        return $value;
    }

    /**
     * @return list<array<string, string>>
     */
    public static function parse(UploadedFile $file, array $requiredHeaders, array $aliases = []): array
    {
        $path = $file->getRealPath();
        $input = $path === false ? false : fopen($path, 'rb');

        if ($input === false) {
            throw ValidationException::withMessages(['file' => 'Không thể đọc tệp CSV.']);
        }

        try {
            $headers = fgetcsv($input, null, ',', '"', '');

            if ($headers === false) {
                throw ValidationException::withMessages(['file' => 'Tệp CSV không có dữ liệu.']);
            }

            $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]);
            $headers = array_map(static fn ($header): string => trim((string) $header), $headers);
            $headers = array_map(static function (string $header) use ($aliases): string {
                foreach ($aliases as $canonical => $acceptedHeaders) {
                    if (in_array($header, $acceptedHeaders, true)) {
                        return $canonical;
                    }
                }

                return $header;
            }, $headers);

            if (count($headers) !== count(array_unique($headers))
                || array_diff($requiredHeaders, $headers) !== []) {
                throw ValidationException::withMessages([
                    'file' => 'Tệp CSV cần có các cột: '.implode(', ', $requiredHeaders).'.',
                ]);
            }

            $rows = [];
            $line = 1;

            while (($values = fgetcsv($input, null, ',', '"', '')) !== false) {
                $line++;

                if ($values === [null] || $values === []) {
                    continue;
                }

                if (count($values) !== count($headers)) {
                    throw ValidationException::withMessages([
                        'file' => "Dòng {$line} có số cột không khớp tiêu đề CSV.",
                    ]);
                }

                $row = array_combine($headers, array_map(
                    static fn ($value): string => trim((string) $value),
                    $values,
                ));

                if (array_filter($row, static fn (string $value): bool => $value !== '') === []) {
                    continue;
                }

                $rows[] = $row;
            }

            if ($rows === []) {
                throw ValidationException::withMessages(['file' => 'Tệp CSV không có dòng dữ liệu.']);
            }

            return $rows;
        } finally {
            fclose($input);
        }
    }
}
