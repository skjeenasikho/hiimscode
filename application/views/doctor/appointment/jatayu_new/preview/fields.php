<?php defined('BASEPATH') or exit('No direct script access allowed');
$e = static function ($v) {
    return html_escape((string)($v ?? ''));
};
$groups = [];
foreach ($fields as $field) {
    if (empty($field['values'])) continue;
    $parents = $field['parents'] ?? [];
    $key = json_encode($parents);
    if (!isset($groups[$key])) $groups[$key] = ['parents' => $parents, 'fields' => []];
    $groups[$key]['fields'][] = $field;
}
$previous = [];
foreach ($groups as $group):
    $parents = $group['parents'];
    foreach ($parents as $level => $heading):
        if (array_slice($previous, 0, $level + 1) === array_slice($parents, 0, $level + 1)) continue;
?>
        <h5 class="preview-subheading <?= $level ? 'preview-subheading-child' : '' ?>"><?= $e($heading) ?></h5>
    <?php endforeach;
    $previous = $parents; ?>
    <div class="row">
        <?php foreach ($group['fields'] as $field): ?>
            <div class="<?= strlen(implode(' ', $field['values'])) > 100 ? 'col-12' : 'col-lg-4 col-md-6' ?> mb-3">
                <div class="preview-field">
                    <div class="preview-label"><?= $e($field['label']) ?></div><?php if (count($field['values']) > 1): foreach ($field['values'] as $value): ?><span class="preview-pill"><?= $e($value) ?></span><?php endforeach;
                                                                                                                                                                                                        else: ?><div class="preview-value"><?= $e($field['values'][0]) ?></div><?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>