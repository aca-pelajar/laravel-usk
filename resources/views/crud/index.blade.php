<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>CRUD Sederhana</h1>
            <a href="{{ url('create') }}">Create</a>
        </div>

        <div class="table-container">
            @if(isset($cruds) && count($cruds) > 0)
            <table border="1" cellspacing="0" cellpadding="5">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Text Field</th>
                        <th>Radio Field</th>
                        <th>Checkbox Field</th>
                        <th>Select Field</th>
                        <th>Date Field</th>
                        <th>File Field</th>
                        <th>Text Area</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cruds as $index => $item)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $item->text_field }}</td>
                        <td>{{ $item->radio_field }}</td>
                        <td>
                            @if ($item->checkbox)
                                {{implode(', ', $item->checkbox)}}
                            @endif
                        </td>
                        <td>{{ $item->select_field }}</td>
                        <td>{{ $item->date_field }}</td>
                        <td>
                            <img src="{{ asset('storage/'.$item->file_field) }}" alt="Preview" width="80">
                        </td>
                        <td>{{ $item->textarea_field }}</td>
                        <td>
                            <a href="{{ route('crud.edit', $item->id) }}">Edit</a> |
                            <form action="{{ route('crud.destroy', $item->id) }}" method="post" style="display:inline;" onsubmit="return confirm('Are you sure about that?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            @endif
        </div>
    </div>
</body>
</html>
