<?php
return [
    'ui.entity-selector' => [
        'value' => [
            'entities' => [
                [
                    'entityId' => 'ithive-iblock-tree-section',
                    'provider' => [
                        'moduleId' => 'ithive.ipr',
                        'className' => '\\IPR\\API\\Ipr\\Provider\\IblockTreeSectionProvider'
                    ],
                ],
                [
                    'entityId' => 'ithive-hliblock-element',
                    'provider' => [
                        'moduleId' => 'ithive.ipr',
                        'className' => '\\IPR\\API\\Ipr\\Provider\\HlIblockElementsProvider'
                    ],
                ],
                [
                    'entityId' => 'ithive_iblock_tree',
                    'provider' => [
                        'moduleId' => 'ithive.ipr',
                        'className' => '\\IPR\\API\\Ipr\\Provider\\IblockTreeProvider'
                    ],
                ],
                [
                    'entityId' => 'ithive-user-property-enumeration',
                    'provider' => [
                        'moduleId' => 'ithive.ipr',
                        'className' => '\\IPR\\API\\Ipr\\Provider\\UserPropertyEnumerationProvider',
                    ],
                ],
                [
                    'entityId' => 'ithive-department',
                    'provider' => [
                        'moduleId' => 'ithive.ipr',
                        'className' => '\\IPR\\API\\Ipr\\Provider\\DepartmentProvider',
                    ],
                ],
            ],
            //'extensions' => ['ithive.ipr.entity-selector'],
        ],
        'readonly' => true,
    ],
    'controllers' => [
        'value' => [
            'defaultNamespace' => '\\IPR\\Controller',
            'restIntegration' => [
                'enabled' => true,
            ],
        ],
        'readonly' => false,
    ],
];
?>

