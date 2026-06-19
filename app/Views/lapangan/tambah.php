<?= view('lapangan/form', [
    'title'      => 'Tambah Data Lapangan',
    'action'     => '/lapangan/simpan',
    'lapangan'   => null,
    'validation' => $validation ?? service('validation')
]) ?>