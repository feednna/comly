<?php

namespace App\Http\Controllers;

use App\Models\FormField;
use App\Models\ProjectRequest;
use Illuminate\Http\Request;

class ProjectFormController extends Controller
{
    /**
     * Вернуть активные поля формы
     */
    public function fields()
    {
        return FormField::where('active', true)
            ->orderBy('id')
            ->get();
    }

    /**
     * Сохранить заявку
     */
    public function submit(Request $request)
    {
        $rules = [];

        $fields = FormField::where('active', true)->get();

        foreach ($fields as $field) {
            $rules[$field->name] = 'required';
        }

        $validated = $request->validate($rules);

        ProjectRequest::create($validated);

        return response()->json(['success' => true]);
    }
}
