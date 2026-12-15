<?php defined('BASEPATH') OR exit('No direct script access allowed');
$prefix = ['male'=>'maleBody','female'=>'femaleBody'][strtolower(trim($gender))] ?? NULL;
$colors=['pain'=>'#ef4444','swelling'=>'#f59e0b','numbness'=>'#3b82f6'];
$labels=['pain'=>'Pain / Tenderness','swelling'=>'Swelling','numbness'=>'Numbness'];
?>
<h5>Pain Mapping</h5>
<?php if($prefix): ?><div class="preview-diagrams">
<?php foreach(['front','back'] as $view): ?><div class="preview-diagram"><div class="text-center mb-2"><?= ucfirst($view) ?> View</div><div class="preview-image"><img src="<?= base_url('public/jatayu/'.$prefix.ucfirst($view).'View.svg') ?>" alt="<?= ucfirst($view) ?> body view">
<?php foreach($marks as $m): $x=$m['xPercent']??NULL;$y=$m['yPercent']??NULL;$type=$m['markerType']??''; if(($m['view']??'')!==$view || !isset($colors[$type]) || !is_numeric($x)||!is_numeric($y)||$x<0||$x>100||$y<0||$y>100) continue; ?>
<span class="preview-marker" title="<?= html_escape($labels[$type].' '.($m['notes']??'')) ?>" style="left:<?= (float)$x ?>%;top:<?= (float)$y ?>%;background:<?= $colors[$type] ?>"></span>
<?php endforeach; ?></div></div><?php endforeach; ?></div><?php else: ?><p>Body image unavailable for recorded gender.</p><?php endif; ?>
<div class="text-center mt-3"><?php foreach($colors as $type=>$color): ?><span class="mr-3"><i class="preview-dot" style="background:<?= $color ?>"></i> <?= $labels[$type] ?></span><?php endforeach; ?></div>
<div class="text-center text-muted small"><?= count($marks) ?> saved markers</div>
