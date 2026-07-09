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
        // 1. Core properties setup (Universal PHP 5+ syntax compatibility)
        $isActive = (isset($item['active']) && $item['active'] === true);
        $cssClass = $isActive ? 'clink_location active' : 'clink_location';

        $label = isset($item['label']) ? $item['label'] : '';
        $url   = isset($item['url']) ? $item['url'] : '#';

        $leadingHtml  = '';
        $trailingHtml = '';

        // 2. Safely process configurations
        if (isset($item['tabIcon']) && is_array($item['tabIcon'])) {
            $tabIconConf = $item['tabIcon'];

            // Process LEADING Icon Element
            if (isset($tabIconConf['leadingIcon']) && !empty($tabIconConf['leadingIcon'])) {
                // Gather dynamic classes
                $lCssArray = isset($tabIconConf['leadingCss']) && is_array($tabIconConf['leadingCss']) ? $tabIconConf['leadingCss'] : array();
                array_unshift($lCssArray, $tabIconConf['leadingIcon']); // Add the icon core class to the front
                $leadingCssString = implode(' ', $lCssArray);

                // Build inline styles
                $leadingStyleString = '';
                if (isset($tabIconConf['leadingStyle']) && is_array($tabIconConf['leadingStyle'])) {
                    foreach ($tabIconConf['leadingStyle'] as $prop => $val) {
                        $leadingStyleString .= $prop . ':' . $val . ';';
                    }
                }

                $leadingHtml = '<i class="' . Html::encode($leadingCssString) . '" style="' . Html::encode($leadingStyleString) . '"></i>';
            }

            // Process TRAILING Icon Element
            if (isset($tabIconConf['trailingIcon']) && !empty($tabIconConf['trailingIcon'])) {
                // Gather dynamic classes
                $tCssArray = isset($tabIconConf['trailingCss']) && is_array($tabIconConf['trailingCss']) ? $tabIconConf['trailingCss'] : array();
                array_unshift($tCssArray, $tabIconConf['trailingIcon']); // Add the icon core class to the front
                $trailingCssString = implode(' ', $tCssArray);

                // Build inline styles
                $trailingStyleString = '';
                if (isset($tabIconConf['trailingStyle']) && is_array($tabIconConf['trailingStyle'])) {
                    foreach ($tabIconConf['trailingStyle'] as $prop => $val) {
                        $trailingStyleString .= $prop . ':' . $val . ';';
                    }
                }

                $trailingHtml = '<i class="' . Html::encode($trailingCssString) . '" style="' . Html::encode($trailingStyleString) . '"></i>';
            }
        }

        // 3. Assemble structural strings cleanly
        $tabContent = trim($leadingHtml . '  ' . Html::encode($label) . '  ' . $trailingHtml);
        ?>

        <li class="<?= Html::encode($cssClass) ?>" id="tab-<?= Html::encode($id) ?>">
            <?= Html::a($tabContent, Url::to($url)) ?>
        </li>
    <?php endforeach; ?>
</ul>