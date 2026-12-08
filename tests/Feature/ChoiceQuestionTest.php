<?php

namespace Tests\Feature;

use App\Enums\Tier;
use App\Models\Attempt;
use App\Models\Module;
use App\Models\User;
use App\Services\Content\ModuleImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ChoiceQuestionTest extends TestCase
{
    use RefreshDatabase;

    private Module $module;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->module = $this->app->make(ModuleImporter::class)->import(File::get(base_path('tests/Fixtures/choice-module.md')));
        $this->user = User::factory()->create();
    }

    /**
     * Starts tier A with only the given question left in it, so the attempt opens on that question.
     */
    private function startWith(string $key): Attempt
    {
        $this->module->questions()->where('tier', Tier::A->value)->where('key', '!=', $key)->delete();

        $this->actingAs($this->user)->post(route('attempts.store', [$this->module, Tier::A->value]))->assertRedirect();

        return Attempt::query()->latest('id')->firstOrFail();
    }

    public function test_standard_choice_shows_lettered_radio_options(): void
    {
        $attempt = $this->startWith('a01');

        $this->get(route('attempts.show', $attempt))
            ->assertOk()
            ->assertSee('Pilihan ganda')
            ->assertSee('data-choice-options', false)
            ->assertSee('name="answer" value="D"', false)
            ->assertSee('The list of items ____ on the desk.')
            ->assertDontSee('class="term-field"', false);
    }

    public function test_error_style_underlines_the_marked_parts_with_their_letters(): void
    {
        $attempt = $this->startWith('a02');

        $this->get(route('attempts.show', $attempt))
            ->assertOk()
            ->assertSee('Cari yang salah')
            ->assertSee('<span class="choice-part-text">has</span><span class="choice-part-letter">B</span>', false)
            ->assertDontSee('[[has]]');
    }

    public function test_a_correct_pick_is_marked_on_the_options(): void
    {
        $attempt = $this->startWith('a01');

        $this->post(route('attempts.answer', $attempt), ['answer' => 'B']);

        $this->assertTrue($attempt->answers()->firstOrFail()->is_correct);
        $this->get(route('attempts.show', $attempt))
            ->assertOk()
            ->assertSee('✓ Benar')
            ->assertSee('✓ jawabanmu')
            ->assertSee('Subjeknya <em>the list</em>', false);
    }

    public function test_a_wrong_pick_shows_both_the_pick_and_the_key(): void
    {
        $attempt = $this->startWith('a01');

        $this->post(route('attempts.answer', $attempt), ['answer' => 'A']);
        $this->post(route('attempts.next', $attempt));

        $this->get(route('attempts.show', $attempt))
            ->assertOk()
            ->assertSee('✗ jawabanmu')
            ->assertSee('✓ jawaban benar');
    }

    public function test_question_bank_marks_the_key(): void
    {
        $this->actingAs($this->user)
            ->get(route('modules.bank', $this->module))
            ->assertOk()
            ->assertSee('✓ jawaban benar')
            ->assertSee('The professors in the department has published several papers.');
    }
}
