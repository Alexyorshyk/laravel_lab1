<?php
namespace App\Http\Requests;
class UpdateProjectRequest extends StoreProjectRequest { public function rules(): array{return ['name'=>['sometimes','required','string','max:255'],'description'=>['sometimes','nullable','string'],'user_id'=>['sometimes','required','integer','exists:users,id']];} }
