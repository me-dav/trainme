<?php

namespace App\Support;

use App\Enums\ChoiceStyle;
use Illuminate\Support\Str;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\ExternalLink\ExternalLinkExtension;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\MarkdownConverter;

/**
 * Renders module Markdown: GitHub-flavoured tables, raw HTML escaped, external links in a new tab,
 * `> [!INSIGHT]`-style callouts, `{S: ...}` sentence-part labels, and h2 anchors for the table of contents.
 * Mermaid and syntax highlighting happen in the browser (resources/js/app.js).
 */
class MarkdownRenderer
{
    /** @var array<string, string> */
    public const CALLOUTS = [
        'NOTE' => 'Catatan',
        'TIP' => 'Tips',
        'WARNING' => 'Hati-hati',
        'DANGER' => 'Bahaya',
        'INSIGHT' => 'Insight lapangan',
    ];

    /**
     * Sentence-part labels: `{S: The students} {V: study}` underlines each part in its colour with the label.
     *
     * @var array<string, string>
     */
    public const SENTENCE_PARTS = [
        'S' => 'Subject',
        'V' => 'Verb',
        'O' => 'Object / complement',
        'C' => 'Connector',
        'K' => 'Keterangan',
        'X' => 'Salah / berlebih',
    ];

    private ?MarkdownConverter $converter = null;

    /**
     * @return array{html: string, toc: list<array{id: string, title: string}>}
     */
    public function document(string $markdown): array
    {
        $html = $this->callouts($this->convert($markdown));
        $toc = [];
        $used = [];

        $html = (string) preg_replace_callback('~<h2>(.*?)</h2>~s', function (array $matches) use (&$toc, &$used): string {
            $title = html_entity_decode(strip_tags($matches[1]), ENT_QUOTES | ENT_HTML5);
            $id = Str::slug($title) ?: 'bagian';
            $base = $id;
            $suffix = 2;

            while (isset($used[$id])) {
                $id = $base.'-'.$suffix++;
            }

            $used[$id] = true;
            $toc[] = ['id' => $id, 'title' => $title];

            return '<h2 id="'.$id.'">'.$matches[1].'</h2>';
        }, $html);

        return ['html' => $html, 'toc' => $toc];
    }

    /**
     * Renders a short Markdown fragment such as a question prompt or explanation.
     */
    public function fragment(?string $markdown): string
    {
        if ($markdown === null || trim($markdown) === '') {
            return '';
        }

        return $this->callouts($this->convert($markdown));
    }

    /**
     * Renders an error-style choice prompt: each `[[part]]` becomes an underlined part labelled A, B, C...
     */
    public function markedSentence(string $markdown): string
    {
        $index = 0;

        return (string) preg_replace_callback(ChoiceStyle::MARKER, function (array $matches) use (&$index): string {
            $letter = chr(ord('A') + $index++);

            return '<span class="choice-part"><span class="choice-part-text">'.$matches[1].'</span>'
                .'<span class="choice-part-letter">'.$letter.'</span></span>';
        }, $this->fragment($markdown));
    }

    private function convert(string $markdown): string
    {
        return $this->sentenceParts($this->converter()->convert($markdown)->getContent());
    }

    /**
     * Replaces `{S: text}` labels outside code blocks and code spans with coloured, labelled parts.
     */
    private function sentenceParts(string $html): string
    {
        $pattern = '~\{('.implode('|', array_keys(self::SENTENCE_PARTS)).'):\s*([^{}]+?)\s*\}~u';
        $segments = preg_split('~(<pre\b.*?</pre>|<code\b.*?</code>)~s', $html, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$html];

        foreach ($segments as $index => $segment) {
            if ($index % 2 === 1) {
                continue;
            }

            // Innermost labels first, so a label may wrap others: `{S: {C: What} she said}`.
            for ($depth = 0; $depth < 3; $depth++) {
                $count = 0;
                $segment = (string) preg_replace_callback($pattern, function (array $matches): string {
                    $role = $matches[1];

                    return '<span class="part part-'.strtolower($role).'" title="'.self::SENTENCE_PARTS[$role].'">'
                        .$matches[2].'<span class="part-label">'.$role.'</span></span>';
                }, $segment, -1, $count);

                if ($count === 0) {
                    break;
                }
            }

            $segments[$index] = $segment;
        }

        return implode('', $segments);
    }

    private function callouts(string $html): string
    {
        $pattern = '~<blockquote>\s*<p>\[!('.implode('|', array_keys(self::CALLOUTS)).')\]\s*~';

        $html = (string) preg_replace_callback($pattern, function (array $matches): string {
            $type = $matches[1];

            return '<blockquote class="callout callout-'.strtolower($type).'"><p class="callout-title">'.self::CALLOUTS[$type].'</p><p>';
        }, $html);

        return str_replace('<p></p>', '', $html);
    }

    private function converter(): MarkdownConverter
    {
        if ($this->converter !== null) {
            return $this->converter;
        }

        $environment = new Environment([
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 50,
            'external_link' => [
                'internal_hosts' => [],
                'open_in_new_window' => true,
                'noopener' => 'external',
                'noreferrer' => 'external',
            ],
        ]);

        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new GithubFlavoredMarkdownExtension);
        $environment->addExtension(new ExternalLinkExtension);

        return $this->converter = new MarkdownConverter($environment);
    }
}
