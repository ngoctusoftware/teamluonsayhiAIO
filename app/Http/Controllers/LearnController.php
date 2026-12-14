<?php
namespace App\Http\Controllers;
use App\Models\{Attempt, Comment, Progress, Unit, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LearnController extends Controller
{
    private function progress(Unit $unit)
    {
        return Progress::firstOrNew(['user_id' => auth()->id(), 'unit_id' => $unit->id]);
    }

    private function done()
    {
        return Progress::where('user_id', auth()->id())->whereNotNull('completed_at')->pluck('unit_id');
    }

    public function preface() { return view('preface', ['preface' => DB::table('books')->value('preface')]); }

    public function books() { return view('books', ['books' => DB::table('books')->get()]); }

    public function choose(int $id)
    {
        abort_unless(DB::table('books')->where('id', $id)->exists(), 404);
        session(['book_id' => $id]);
        return redirect()->route('units');
    }

    public function units()
    {
        if (! session('book_id')) return redirect()->route('books');
        return view('units', ['units' => Unit::where('book_id', session('book_id'))->orderBy('number')->get(), 'done' => $this->done()]);
    }

    public function lesson(Unit $unit)
    {
        return view('lesson', ['unit' => $unit, 'progress' => $this->progress($unit)]);
    }

    public function complete(Request $r, Unit $unit)
    {
        $data = $r->validate(['writing' => 'nullable|string|max:12000']);
        $progress = $this->progress($unit);
        $progress->writing = $data['writing'] ?? null;
        if ($r->has('done')) $progress->completed_at ??= now();
        $progress->save();
        return $r->has('done') ? redirect()->route('test', $unit) : back()->with('status', 'Đã lưu bài viết.');
    }

    public function tests()
    {
        return view('tests', [
            'units' => Unit::whereIn('id', $this->done())->orderBy('number')->get(),
            'attempts' => Attempt::with('unit')->where('user_id', auth()->id())->latest('id')->get(),
        ]);
    }

    public function test(Unit $unit)
    {
        abort_unless($this->done()->contains($unit->id), 403);
        return view('test', ['unit' => $unit->load('questions')]);
    }

    public function submit(Request $r, Unit $unit)
    {
        abort_unless($this->done()->contains($unit->id), 403);
        $given = $r->validate(['a' => 'required|array', 'a.*' => 'nullable|string|max:100'])['a'];
        $clean = fn ($v) => mb_strtolower(trim(preg_replace('/\s+/', ' ', (string) $v)));
        $rows = $unit->questions->map(fn ($q) => [
            'prompt' => $q->prompt,
            'given' => $q->choices ? ($q->choices[$given[$q->id] ?? -1] ?? '') : ($given[$q->id] ?? ''),
            'right' => $q->choices ? $q->choices[$q->answer] : $q->answer,
            'ok' => $clean($given[$q->id] ?? '') === $clean($q->answer),
        ]);
        $attempt = Attempt::create(['user_id' => auth()->id(), 'unit_id' => $unit->id,
            'score' => $rows->where('ok', true)->count(), 'total' => $rows->count(), 'answers' => $rows]);
        return redirect()->route('result', $attempt);
    }

    public function result(Attempt $attempt)
    {
        abort_unless($attempt->user_id === auth()->id() || auth()->user()->is_admin, 403);
        return view('result', compact('attempt'));
    }

    public function comments()
    {
        $admin = (bool) auth()->user()->is_admin;
        return view('comments', [
            'comments' => Comment::with('unit')->when(! $admin, fn ($q) => $q->where('user_id', auth()->id()))->latest('id')->get(),
            'attempts' => $admin ? Attempt::with('unit', 'user')->latest('id')->limit(50)->get() : collect(),
        ]);
    }

    public function comment(Request $r)
    {
        abort_unless(auth()->user()->is_admin, 403);
        $data = $r->validate(['attempt_id' => 'required|exists:attempts,id', 'body' => 'required|max:2000']);
        $a = Attempt::findOrFail($data['attempt_id']);
        Comment::create(['user_id' => $a->user_id, 'unit_id' => $a->unit_id, 'body' => $data['body']]);
        return back()->with('status', 'Đã gửi nhận xét.');
    }
}
