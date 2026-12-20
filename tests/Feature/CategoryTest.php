<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_can_reference_its_parent_category(): void
    {
        $parent = Category::create([
            'name' => 'Parent',
            'slug' => 'parent',
        ]);
        $child = Category::create([
            'name' => 'Child',
            'slug' => 'child',
            'parent_id' => $parent->id,
        ]);

        $this->assertSame($parent->id, $child->parent_id);
        $this->assertTrue($child->parent->is($parent));
        $this->assertTrue($parent->children->contains($child));
    }
}
