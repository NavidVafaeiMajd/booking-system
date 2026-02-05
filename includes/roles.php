<?php
function dbs_create_roles() {
    remove_role('doctor');

    add_role('doctor', 'Doctor', [
        'read' => true,
    ]);
}
