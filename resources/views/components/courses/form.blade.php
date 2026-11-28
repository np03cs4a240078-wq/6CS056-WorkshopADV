@props(['course'])

<x-form-input name="code" label="Course Code" :value="$course->code" />
<x-form-input name="title" label="Title" :value="$course->title" />
<x-form-input name="credits" label="Credits" type="number" min="1" :value="$course->credits" />
<x-form-textarea name="description" label="Description" :value="$course->description" />