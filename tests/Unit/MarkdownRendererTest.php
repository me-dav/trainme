<?php

namespace Tests\Unit;

use App\Support\MarkdownRenderer;
use PHPUnit\Framework\TestCase;

class MarkdownRendererTest extends TestCase
{
    public function test_sentence_parts_are_underlined_with_their_label(): void
    {
        $html = (new MarkdownRenderer)->fragment('{S: The *migration* of birds} {V: depends} on daylight.');

        $this->assertStringContainsString(
            '<span class="part part-s" title="Subject">The <em>migration</em> of birds<span class="part-label">S</span></span>',
            $html,
        );
        $this->assertStringContainsString('<span class="part part-v" title="Verb">depends<span class="part-label">V</span></span>', $html);
    }

    public function test_a_label_may_wrap_other_labels(): void
    {
        $html = (new MarkdownRenderer)->fragment('{S: {C: What} she said} {V: surprised} us.');

        $this->assertStringStartsWith('<p><span class="part part-s" title="Subject"><span class="part part-c" title="Connector">What', $html);
        $this->assertStringNotContainsString('{', $html);
    }

    public function test_sentence_parts_work_inside_table_cells(): void
    {
        $html = (new MarkdownRenderer)->document("| Kalimat |\n|---|\n| {S: She} {V: teaches} |\n")['html'];

        $this->assertStringContainsString('part part-s', $html);
        $this->assertStringContainsString('part part-v', $html);
    }

    public function test_code_and_unknown_labels_are_left_alone(): void
    {
        $html = (new MarkdownRenderer)->fragment("`{S: kode}` dan {Z: bukan label}\n\n```text\n{V: blok}\n```");

        $this->assertStringContainsString('<code>{S: kode}</code>', $html);
        $this->assertStringContainsString('{Z: bukan label}', $html);
        $this->assertStringContainsString('{V: blok}', $html);
        $this->assertStringNotContainsString('part-label', $html);
    }

    public function test_marked_sentence_letters_the_choice_parts(): void
    {
        $html = (new MarkdownRenderer)->markedSentence('The [[students]] [[is]] here.');

        $this->assertStringContainsString('<span class="choice-part-text">is</span><span class="choice-part-letter">B</span>', $html);
    }
}
