<?php
final class Ledger
{
    public static function post(string $reference, string $description, array $lines, ?int $approvedBy=null): int
    {
        $debits = array_sum(array_column($lines, 'debit'));
        $credits = array_sum(array_column($lines, 'credit'));
        if (round($debits, 2) !== round($credits, 2) || $debits <= 0) {
            throw new InvalidArgumentException('Journal entry is not balanced.');
        }
        return Database::transaction(function(PDO $pdo) use ($reference,$description,$lines,$approvedBy) {
            $stmt = $pdo->prepare('INSERT INTO journal_entries(reference,entry_date,description,status,created_by,approved_by,created_at) VALUES(?,CURDATE(),?,"posted",?,?,NOW())');
            $stmt->execute([$reference,$description,Auth::id(),$approvedBy ?: Auth::id()]);
            $journalId = (int)$pdo->lastInsertId();
            $lineStmt = $pdo->prepare('INSERT INTO journal_lines(journal_entry_id,account_id,member_id,debit,credit,narration) VALUES(?,?,?,?,?,?)');
            foreach ($lines as $line) {
                $lineStmt->execute([$journalId,$line['account_id'],$line['member_id'] ?? null,$line['debit'] ?? 0,$line['credit'] ?? 0,$line['narration'] ?? $description]);
            }
            return $journalId;
        });
    }
}
