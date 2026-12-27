<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'degree', 'description', 'image_url', 'sort_order'])]
class StudyProgram extends Model {}
