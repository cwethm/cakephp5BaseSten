<?php
declare(strict_types=1);

namespace LemonInterop\Export;

/**
 * Collects everything skipped, refused or suspicious during an export. Written next to the RDF output.
 */
final class AuditReport
{
    /**
     * @var list<array{code: string, subject: string, id: int|string, message: string}>
     */
    private array $issues = [];

    /**
     * Record an issue against its source record.
     */
    public function add(string $code, string $subject, int|string $id, string $message): void
    {
        $this->issues[] = ['code' => $code, 'subject' => $subject, 'id' => $id, 'message' => $message];
    }

    /**
     * @return array<string, int>
     */
    public function countsByCode(): array
    {
        $counts = [];
        foreach ($this->issues as $issue) {
            $counts[$issue['code']] = ($counts[$issue['code']] ?? 0) + 1;
        }
        ksort($counts);

        return $counts;
    }

    /**
     * @return list<array{code: string, subject: string, id: int|string, message: string}>
     */
    public function issues(): array
    {
        return $this->issues;
    }

    /**
     * Render summary counts followed by issue details.
     */
    public function toText(): string
    {
        $lines = ['# OntoLex export audit', ''];
        foreach ($this->countsByCode() as $code => $count) {
            $lines[] = sprintf('%-28s %6d', $code, $count);
        }
        $lines[] = '';
        foreach ($this->issues as $issue) {
            $lines[] = sprintf('%s	%s	%s	%s', $issue['code'], $issue['subject'], $issue['id'], $issue['message']);
        }

        return implode("\n", $lines) . "\n";
    }
}
