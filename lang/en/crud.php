<?php

return [
    'common' => [
        'actions' => 'Actions',
        'create' => 'Create',
        'edit' => 'Edit',
        'update' => 'Update',
        'new' => 'New',
        'cancel' => 'Cancel',
        'attach' => 'Attach',
        'detach' => 'Detach',
        'save' => 'Save',
        'delete' => 'Delete',
        'delete_selected' => 'Delete selected',
        'search' => 'Search...',
        'back' => 'Back to Index',
        'are_you_sure' => 'Are you sure?',
        'no_items_found' => 'No items found',
        'created' => 'Successfully created',
        'saved' => 'Saved successfully',
        'removed' => 'Successfully removed',
    ],

    'users' => [
        'name' => 'Users',
        'index_title' => 'Users List',
        'new_title' => 'New User',
        'create_title' => 'Create User',
        'edit_title' => 'Edit User',
        'show_title' => 'Show User',
        'inputs' => [
            'name' => 'Name',
            'nik' => 'Nik',
            'email' => 'Email',
            'password' => 'Password',
            'role' => 'Role',
            'status' => 'Status',
        ],
    ],

    'all_identitas' => [
        'name' => 'All Identitas',
        'index_title' => 'AllIdentitas List',
        'new_title' => 'New Identitas',
        'create_title' => 'Create Identitas',
        'edit_title' => 'Edit Identitas',
        'show_title' => 'Show Identitas',
        'inputs' => [
            'user_id' => 'User',
            'nik' => 'Nik',
            'gender' => 'Gender',
            'nama' => 'Nama',
            'agama' => 'Agama',
            'pekerjaan' => 'Pekerjaan',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'kewarganegaraan' => 'Kewarganegaraan',
            'status' => 'Status',
            'alamat' => 'Alamat',
        ],
    ],

    'jenis_pengajuans' => [
        'name' => 'Jenis Pengajuans',
        'index_title' => 'JenisPengajuans List',
        'new_title' => 'New Jenis pengajuan',
        'create_title' => 'Create JenisPengajuan',
        'edit_title' => 'Edit JenisPengajuan',
        'show_title' => 'Show JenisPengajuan',
        'inputs' => [
            'kode' => 'Kode',
            'nama_pengajuan' => 'Nama Pengajuan',
            'persyaratan' => 'Persyaratan',
        ],
    ],

    'pengajuans' => [
        'name' => 'Pengajuans',
        'index_title' => 'Pengajuans List',
        'new_title' => 'New Pengajuan',
        'create_title' => 'Create Pengajuan',
        'edit_title' => 'Edit Pengajuan',
        'show_title' => 'Show Pengajuan',
        'inputs' => [
            'jenis_pengajuan_id' => 'Jenis Pengajuan',
            'keperluan' => 'Keperluan',
            'data' => 'Data',
        ],
    ],

    'surats' => [
        'name' => 'Surats',
        'index_title' => 'Surats List',
        'new_title' => 'New Surat',
        'create_title' => 'Create Surat',
        'edit_title' => 'Edit Surat',
        'show_title' => 'Show Surat',
        'inputs' => [
            'user_id' => 'User',
            'pengajuan_id' => 'Pengajuan',
            'keperluan' => 'Keperluan',
            'nama_usaha' => 'Nama Usaha',
            'rincian' => 'Rincian',
            'keterangan' => 'Keterangan',
            'nama_pejabat' => 'Nama Pejabat',
            'jabatan' => 'Jabatan',
            'status' => 'Status',
        ],
    ],

    'roles' => [
        'name' => 'Roles',
        'index_title' => 'Roles List',
        'create_title' => 'Create Role',
        'edit_title' => 'Edit Role',
        'show_title' => 'Show Role',
        'inputs' => [
            'name' => 'Name',
        ],
    ],

    'permissions' => [
        'name' => 'Permissions',
        'index_title' => 'Permissions List',
        'create_title' => 'Create Permission',
        'edit_title' => 'Edit Permission',
        'show_title' => 'Show Permission',
        'inputs' => [
            'name' => 'Name',
        ],
    ],
];
