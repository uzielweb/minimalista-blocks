<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$data    = $displayData['data'] ?? [];
$title   = trim((string) ($data['title'] ?? ''));
$caption = trim((string) ($data['caption'] ?? ''));
$lines   = preg_split('/\r\n|\r|\n/', trim((string) ($data['csv'] ?? ''))) ?: [];
$lines   = array_values(array_filter($lines, static fn (string $l): bool => trim($l) !== ''));
if ($lines === []) {
    return;
}
$sep  = str_contains($lines[0], ';') ? ';' : ',';
$head = str_getcsv($lines[0], $sep);
$body = \array_slice($lines, 1);
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
        <?php if ($caption !== '') : ?><caption><?php echo htmlspecialchars($caption, \ENT_QUOTES, 'UTF-8'); ?></caption><?php endif; ?>
        <thead class="table-light">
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
