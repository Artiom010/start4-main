<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table = 'menu';
    protected string $translations = 'menu_translations';

    public function all($lang): array
    {
        return $this->db->table($this->table)
            ->select("$this->table.*, $this->translations.uri, $this->translations.title")
            ->join($this->translations, "$this->translations.menu_id = $this->table.id")
            ->where("locale", $lang)
            ->orderBy('order asc')
            ->get()->getResultArray();
    }

    public function one($id, $lang): array
    {
        $object = $this->db->table($this->table)
            ->select("$this->table.*, $this->translations.uri, $this->translations.title")
            ->join($this->translations, "$this->translations.menu_id = $this->table.id")
            ->where("locale", $lang)
            ->where("$this->table.id", $id)
            ->get()->getRowArray();

        if($object) {
            $builder = $this->db->table($this->translations)
                ->where("$this->translations.menu_id", $object['id']);
            $object['translations'] = getIndexedResultArray($builder, 'locale');
        }

        return $object;
    }

    public function updateTranslations($data): void
    {
        $this->db->table($this->translations)->updateBatch($data, 'id');
    }

    public function insertTranslations($data): void
    {
        $this->db->table($this->translations)->insertBatch($data);
    }


    public function getMenu(): ?array
    {
        $data = $this->db->table($this->table)
            ->get()->getResultArray();

        $menu = [];
        foreach ($data as $item) {
            $menu['all'][] = $item;

            if($item['isShown'] && $item['onTop']) {
                $menu['top'][] = $item;
            }

            if($item['isShown'] && $item['onBottom']) {
                $menu['bottom'][] = $item;
            }
        }

        return $menu;
    }
}
