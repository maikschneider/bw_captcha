<?php

use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

call_user_func(static function () {
    ExtensionManagementUtility::addTypoScriptSetup(trim('
            module.tx_form {
                settings {
                    yamlConfigurations {
                        1623227656 = EXT:bw_captcha/Configuration/Yaml/FormConfiguration.yaml
                    }
                }
            }
        '));

    // Since TYPO3 14.2, form elements without a stage partial are rendered by the <typo3-form-form-element-stage-item> web component
    if (version_compare((new Typo3Version())->getBranch(), '14.2', '<')) {
        ExtensionManagementUtility::addTypoScriptSetup(
            'module.tx_form.settings.yamlConfigurations.1623227657 = EXT:bw_captcha/Configuration/Yaml/FormEditorStageTemplate.yaml'
        );
    }

    $GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'] ??= [];
    if (!in_array('now', $GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'], true)) {
        $GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'][] = 'now';
    }
});
