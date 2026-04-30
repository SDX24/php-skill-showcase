<?php

function update_form($student) {
    return '<form class="update-form" action="/labs/lab5/students/update/" method="POST"><input type="hidden" name="id" value="' . $student['id'] . '"><input type="text" name="name" value="' . $student['name'] . '"><input type="email" name="email" value="' . $student['email'] . '"><button type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/><path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7M7 3v4a1 1 0 0 0 1 1h7"/></g></svg></button></form>';
}

function delete_form($id) {
    return '<form class="delete-form" action="/labs/lab5/students/delete/" method="POST"><input type="hidden" name="id" value="' . $id . '"><button><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 5a2 2 0 0 0-1.344.519l-6.328 5.74a1 1 0 0 0 0 1.481l6.328 5.741A2 2 0 0 0 10 19h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm2 4l6 6m0-6l-6 6"/></svg></button></form>';
}

function create_form() {
    return '<form action="/labs/lab5/students/create" method="POST"><input type="text" name="name" id="name" placeholder="Name"><input type="text" name="email" id="email" placeholder="Email"><button type="submit">Add New Student</button></form>';
}

?>