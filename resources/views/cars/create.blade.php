@extends('cars.app')
    <div class="m-auto w-4/8 py-24">
        <div class="text-center">
            <h1 class="text-5x1 uppercase-bold">Create Car</h1>
        </div>
    </div>

    @if($errors->any())
       <div class="text-red-500">
        <u1>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </u1>
    </div>
    @endif


    <div class="flex justify-center pt-16">
        <div class="block">
            <form action="{{ route('cars.store') }}" method="POST"
            enctype="multipart/form-data">
                @csrf
                <input
                type="text"
                class="block shawdow-5x1 mb-10 p-2 w-80 italic placeholder-gray-400"
                name="name"
                placeholder="Brand Name..."
                id="name" required>

                <input type="text" name="founded" placeholder="founded..." id="founded" required>

                <div class="block shadow-5x1 mb-10 p-2 w-80">
                    <label
                      for="image"
                      class="bg-gray-100 cursor-pointer text-center 
                      itallic placeholder-gray-400 hover:bg-gray-20 block p-2">
                    upload image
                </label>
                <input
                     type="file"
                     name="image"
                     id="image">
                </div>

                <textarea name="description"
                id="description"
                rows="4"
                class="block shadow5x1 mb-10 p-2 w-20 italic
                placeholder-gray-400"
                placeholder="Description"></textarea>

                <button type="submit" class="bg-green-500 block-shadow-5x1
                 mb-10 p-2 w-80 uppercase font-bold">
                    Submit
                </button>
            </form>
        </div>
    </div>
    @section('content')

    @endsection