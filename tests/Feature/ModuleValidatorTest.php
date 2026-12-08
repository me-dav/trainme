<?php

namespace Tests\Feature;

use App\Services\Content\ModuleImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ModuleValidatorTest extends TestCase
{
    use RefreshDatabase;

    private function fixture(): string
    {
        return File::get(base_path('tests/Fixtures/mini-module.md'));
    }

    private function choiceFixture(): string
    {
        return File::get(base_path('tests/Fixtures/choice-module.md'));
    }

    private function errorsFor(string $raw): string
    {
        return implode("\n", $this->app->make(ModuleImporter::class)->analyze($raw)->report->errors);
    }

    public function test_fixture_module_is_valid(): void
    {
        $analysis = $this->app->make(ModuleImporter::class)->analyze($this->fixture());

        $this->assertSame([], $analysis->report->errors);
        $this->assertCount(4, $analysis->report->definition['questions']);
    }

    public function test_every_module_in_the_content_directory_is_valid(): void
    {
        $files = collect(File::allFiles(base_path('content')))
            ->filter(fn ($file): bool => $file->getExtension() === 'md' && $file->getFilename() !== 'FORMAT.md');

        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $report = $this->app->make(ModuleImporter::class)->analyze($file->getContents())->report;

            $this->assertSame([], $report->errors, $file->getRelativePathname().' memiliki error');
        }
    }

    public function test_missing_frontmatter_is_reported(): void
    {
        $this->assertStringContainsString('frontmatter', $this->errorsFor("# Hanya markdown\n"));
    }

    public function test_invalid_yaml_reports_the_problem(): void
    {
        $this->assertStringContainsString('YAML frontmatter tidak valid', $this->errorsFor("---\nformat: 1\nid: [tidak ditutup\n---\nbody"));
    }

    public function test_self_test_catches_a_wrong_answer_key(): void
    {
        $raw = str_replace("fail: ['chmod +x deploy.sh']", "fail: ['chmod u+x deploy.sh']", $this->fixture());

        $this->assertStringContainsString('seharusnya SALAH dinilai benar', $this->errorsFor($raw));
    }

    public function test_self_test_catches_a_scenario_example_that_does_not_pass(): void
    {
        $raw = str_replace("          namei -l /srv/app/storage\n          chgrp", "          ls /srv/app/storage\n          chgrp", $this->fixture());

        $this->assertStringContainsString('seharusnya BENAR dinilai salah', $this->errorsFor($raw));
    }

    public function test_numeric_answers_must_be_quoted(): void
    {
        $raw = str_replace("answers: ['750']", 'answers: [750]', $this->fixture());

        $this->assertStringContainsString('tanda kutip', $this->errorsFor($raw));
    }

    public function test_invalid_regex_is_reported(): void
    {
        $raw = str_replace("patterns: ['namei\\s+-l']", "patterns: ['namei(']", $this->fixture());

        $this->assertStringContainsString('regex tidak valid', $this->errorsFor($raw));
    }

    public function test_duplicate_question_ids_are_reported(): void
    {
        $raw = str_replace('  - id: a02', '  - id: a01', $this->fixture());

        $this->assertStringContainsString('dipakai lebih dari sekali', $this->errorsFor($raw));
    }

    public function test_unknown_objective_is_reported(): void
    {
        $raw = preg_replace('/objective: chmod/', 'objective: missing', $this->fixture(), 1);

        $this->assertStringContainsString('objective `missing`', $this->errorsFor($raw));
    }

    public function test_scenario_requires_a_passing_example(): void
    {
        $raw = str_replace(
            "    tests:\n      pass:\n        - |\n          namei -l /srv/app/storage\n          chgrp -R www-data /srv/app/storage\n",
            "    tests:\n",
            $this->fixture(),
        );

        $this->assertStringContainsString('minimal satu `tests.pass`', $this->errorsFor($raw));
    }

    public function test_choice_fixture_module_is_valid(): void
    {
        $report = $this->app->make(ModuleImporter::class)->analyze($this->choiceFixture())->report;

        $this->assertSame([], $report->errors);
        $this->assertSame(['style' => 'error', 'choices' => ['professors', 'has', 'several', 'papers'], 'answer' => 'B'], array_diff_key($report->definition['questions'][1]['spec'], ['tests' => true]));
    }

    public function test_choice_answer_must_be_one_of_the_option_letters(): void
    {
        $raw = str_replace("choices: ['are', 'is', 'were', 'be']
    answer: B", "choices: ['are', 'is', 'were', 'be']
    answer: E", $this->choiceFixture());

        $this->assertStringContainsString('`answer` wajib huruf pilihan yang benar (A, B, C, D)', $this->errorsFor($raw));
    }

    public function test_choice_needs_two_to_five_unique_options(): void
    {
        $this->assertStringContainsString('2–5 pilihan', $this->errorsFor(str_replace("['are', 'is', 'were', 'be']", "['is']", $this->choiceFixture())));
        $this->assertStringContainsString('pilihan yang sama', $this->errorsFor(str_replace("['are', 'is', 'were', 'be']", "['is', 'is', 'are']", $this->choiceFixture())));
    }

    public function test_error_style_takes_its_options_from_the_marked_parts(): void
    {
        $unmarked = str_replace('The [[professors]] in the department [[has]] published [[several]] [[papers]].', 'The professors has papers.', $this->choiceFixture());
        $withChoices = str_replace('    style: error
', "    style: error
    choices: ['a', 'b']
", $this->choiceFixture());

        $this->assertStringContainsString('2–5 bagian bertanda `[[...]]`', $this->errorsFor($unmarked));
        $this->assertStringContainsString('`choices` tidak dipakai untuk style error', $this->errorsFor($withChoices));
    }

    public function test_choice_rejects_text_answer_fields_and_unknown_styles(): void
    {
        $this->assertStringContainsString('`answers` tidak dipakai untuk type choice', $this->errorsFor(str_replace('    answer: C', "    answer: C
    answers: ['is']", $this->choiceFixture())));
        $this->assertStringContainsString('`style` harus `standard` atau `error`', $this->errorsFor(str_replace('style: error', 'style: underline', $this->choiceFixture())));
    }

    public function test_self_test_catches_a_wrong_choice_example(): void
    {
        $raw = str_replace("fail: ['A']", "fail: ['C']", $this->choiceFixture());

        $this->assertStringContainsString('seharusnya SALAH dinilai benar', $this->errorsFor($raw));
    }

    public function test_answer_keys_piled_on_one_letter_produce_a_warning(): void
    {
        $question = "  - id: x%d
    tier: B
    type: choice
    prompt: Pick.
    choices: ['x', 'y']
    answer: A
    source: https://example.com
";
        $raw = str_replace('---

# Choice', implode('', array_map(fn (int $i): string => sprintf($question, $i), range(1, 5))).'---

# Choice', $this->choiceFixture());
        $report = $this->app->make(ModuleImporter::class)->analyze($raw)->report;

        $this->assertSame([], $report->errors);
        $this->assertStringContainsString('menumpuk di huruf A (5 dari 8 soal)', implode('
', $report->warnings));
    }

    public function test_small_question_banks_produce_a_warning_not_an_error(): void
    {
        $report = $this->app->make(ModuleImporter::class)->analyze(str_replace('  A: 2', '  A: 5', $this->fixture()))->report;

        $this->assertSame([], $report->errors);
        $this->assertStringContainsString('hanya 2 soal', implode("\n", $report->warnings));
    }
}
