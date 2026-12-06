<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$data    = $displayData['data'] ?? [];
$striped = !empty($data['striped']) && $data['striped'] !== '0';
$hover   = !empty($data['hover']) && $data['hover'] !== '0';
$lines   = preg_split('/\r\n|\r|\n/', trim((string) ($data['csv'] ?? ''))) ?: [];
$lines   = array_values(array_filter($lines, static fn (string $l): bool => trim($l) !== ''));
if ($lines === []) {
    return;
}
$sep = str_contains($lines[0], ';') ? ';' : ',';
$head = str_getcsv($lines[0], $sep);
$body = \array_slice($lines, 1);
?>
<div class="table-responsive">
    <table class="table align-middle<?php echo $striped ? ' table-striped' : ''; ?><?php echo $hover ? ' table-hover' : ''; ?>">
        <thead>
            <tr>
                <?php foreach ($head as $cell) : ?>
                    <th scope="col"><?php echo htmlspecialchars(trim((string) $cell), \ENT_QUOTES, 'UTF-8'); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($body as $rowLine) : ?>
                <tr>
                    <?php foreach (str_getcsv($rowLine, $sep) as $cell) : ?>
                        <td><?php echo htmlspecialchars(trim((string) $cell), \ENT_QUOTES, 'UTF-8'); ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
