<?php

use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var array $items The processed tab menu configuration items array matrix passed from the Widget context.
 */
?>

<ul class="sub-menu-location-tabs">
    <?php foreach ($items as $id => $item): ?>
        <?php
        // Pure backward-compatible array parsing (Works seamlessly from PHP 5.6 to 8.x+)
        $isActive = (isset($item['active']) && $item['active'] === true);
        $cssClass = $isActive ? 'clink_location active' : 'clink_location';

        $label = isset($item['label']) ? $item['label'] : '';
        $url   = isset($item['url']) ? $item['url'] : '#';

        $iconConfig = (isset($item['icon']) && is_array($item['icon'])) ? $item['icon'] : [];
        $positions  = [
            'leading'  => 'eltab-icon-leading',
            'trailing' => 'eltab-icon-trailing',
        ];
        $iconHtml   = [
            'leading'  => '',
            'trailing' => '',
        ];

        foreach ($positions as $position => $positionClass) {
            $config = (isset($iconConfig[$position]) && is_array($iconConfig[$position])) ? $iconConfig[$position] : [];
            $iconClass = isset($config['icon']) && is_string($config['icon']) ? trim($config['icon']) : '';
            $iconStyle = isset($config['style']) && is_string($config['style']) ? trim($config['style']) : '';

            if ($iconClass !== '') {
                $styleAttr = ($iconStyle !== '') ? ' style="' . Html::encode($iconStyle) . '"' : '';
                $iconHtml[$position] = '<i class="' . Html::encode($iconClass . ' ' . $positionClass) . '"'
                    . $styleAttr . ' aria-hidden="true"></i>';
            }
        }
        ?>
        <li class="<?= Html::encode($cssClass) ?>" id="tab-<?= Html::encode($id) ?>">
            <?= Html::a(
                $iconHtml['leading'] . Html::encode($label) . $iconHtml['trailing'],
                Url::to($url)
            ) ?>
        </li>
    <?php endforeach; ?>
</ul>
