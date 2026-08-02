<?php

namespace App;

enum RoleKey: string
{
    case Admin = 'admin';
    case Student = 'student';
    case Teacher = 'teacher';
}
