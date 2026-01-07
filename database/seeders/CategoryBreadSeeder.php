<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use TCG\Voyager\Models\DataType;
use TCG\Voyager\Models\DataRow;
use TCG\Voyager\Models\MenuItem;
use TCG\Voyager\Models\Menu;

class CategoryBreadSeeder extends Seeder
{
    public function run()
    {
        // Create Data Type
        $dataType = DataType::firstOrNew(['slug' => 'categories']);
        if (!$dataType->exists) {
            $dataType->fill([
                'name'                  => 'categories',
                'display_name_singular' => 'Ангилал',
                'display_name_plural'   => 'Ангилалууд',
                'icon'                  => 'voyager-categories',
                'model_name'            => 'App\\Models\\Category',
                'controller'            => '',
                'generate_permissions'  => 1,
                'description'           => '',
                'server_side'           => 1,
            ])->save();
        }

        // Create Data Rows
        $dataRows = [
            [
                'field'         => 'id',
                'type'          => 'number',
                'display_name'  => 'ID',
                'required'      => 1,
                'browse'        => 0,
                'read'          => 0,
                'edit'          => 0,
                'add'           => 0,
                'delete'        => 0,
                'details'       => '{}',
                'order'         => 1,
            ],
            [
                'field'         => 'name',
                'type'          => 'text',
                'display_name'  => 'Нэр',
                'required'      => 1,
                'browse'        => 1,
                'read'          => 1,
                'edit'          => 1,
                'add'           => 1,
                'delete'        => 1,
                'details'       => '{}',
                'order'         => 2,
            ],
            [
                'field'         => 'slug',
                'type'          => 'text',
                'display_name'  => 'Slug',
                'required'      => 1,
                'browse'        => 1,
                'read'          => 1,
                'edit'          => 1,
                'add'           => 1,
                'delete'        => 1,
                'details'       => json_encode([
                    'slugify' => [
                        'origin' => 'name'
                    ]
                ]),
                'order'         => 3,
            ],
            [
                'field'         => 'description',
                'type'          => 'text_area',
                'display_name'  => 'Тайлбар',
                'required'      => 0,
                'browse'        => 0,
                'read'          => 1,
                'edit'          => 1,
                'add'           => 1,
                'delete'        => 1,
                'details'       => '{}',
                'order'         => 4,
            ],
            [
                'field'         => 'parent_id',
                'type'          => 'select_dropdown',
                'display_name'  => 'Эцэг ангилал',
                'required'      => 0,
                'browse'        => 1,
                'read'          => 1,
                'edit'          => 1,
                'add'           => 1,
                'delete'        => 1,
                'details'       => json_encode([
                    'default' => '',
                    'null' => '',
                    'options' => [],
                    'relationship' => [
                        'key' => 'id',
                        'label' => 'name',
                        'model' => 'App\\Models\\Category',
                        'type' => 'belongsTo',
                    ],
                ]),
                'order'         => 5,
            ],
            [
                'field'         => 'order',
                'type'          => 'number',
                'display_name'  => 'Эрэмбэ',
                'required'      => 0,
                'browse'        => 1,
                'read'          => 1,
                'edit'          => 1,
                'add'           => 1,
                'delete'        => 1,
                'details'       => json_encode([
                    'default' => 0
                ]),
                'order'         => 6,
            ],
            [
                'field'         => 'is_active',
                'type'          => 'checkbox',
                'display_name'  => 'Идэвхтэй',
                'required'      => 0,
                'browse'        => 1,
                'read'          => 1,
                'edit'          => 1,
                'add'           => 1,
                'delete'        => 1,
                'details'       => json_encode([
                    'on' => 'Тийм',
                    'off' => 'Үгүй',
                    'checked' => true,
                ]),
                'order'         => 7,
            ],
            [
                'field'         => 'created_at',
                'type'          => 'timestamp',
                'display_name'  => 'Үүсгэсэн',
                'required'      => 0,
                'browse'        => 1,
                'read'          => 1,
                'edit'          => 0,
                'add'           => 0,
                'delete'        => 0,
                'details'       => '{}',
                'order'         => 8,
            ],
            [
                'field'         => 'updated_at',
                'type'          => 'timestamp',
                'display_name'  => 'Шинэчилсэн',
                'required'      => 0,
                'browse'        => 0,
                'read'          => 1,
                'edit'          => 0,
                'add'           => 0,
                'delete'        => 0,
                'details'       => '{}',
                'order'         => 9,
            ],
        ];

        foreach ($dataRows as $row) {
            $dataRow = DataRow::firstOrNew([
                'data_type_id' => $dataType->id,
                'field'        => $row['field'],
            ]);
            if (!$dataRow->exists) {
                $dataRow->fill($row)->save();
            }
        }

        // Add to menu if not exists
        $menu = Menu::where('name', 'admin')->firstOrFail();
        $menuItem = MenuItem::firstOrNew([
            'menu_id' => $menu->id,
            'title'   => 'Ангилалууд',
            'url'     => '',
            'route'   => 'voyager.categories.index',
        ]);
        if (!$menuItem->exists) {
            $menuItem->fill([
                'target'     => '_self',
                'icon_class' => 'voyager-categories',
                'color'      => null,
                'parent_id'  => null,
                'order'      => 8,
            ])->save();
        }
    }
}
