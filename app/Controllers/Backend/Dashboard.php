<?php

namespace App\Controllers\Backend;

use App\Controllers\BackendController;

class Dashboard extends BackendController
{
    public function checkbox(): void
    {
        $table = $this->request->getPost('table');
        $col = $this->request->getPost('col');
        $id = $this->request->getPost('id');
        $value = $this->request->getPost('value');

        $result = ($this->db->table($table)->where("id", $id)->update([$col => $value])) ? 200 : 500;

        $response['status'] = $result;

        echo json_encode($response);
    }

    public function col(): void
    {
        $table = $this->request->getPost('table');
        $col = $this->request->getPost('col');
        $id = $this->request->getPost('id');

        $item = $this->db->table($table)->where("id", $id)->get()->getRow();

        $result = ($this->db->table($table)->where("id", $id)->update([$col => ''])) ? 200 : 500;
        $response['status'] = $result;

        if($result === 200) unlink_files($table, $item->$col);

        echo json_encode($response);
    }
}
