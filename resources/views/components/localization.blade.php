<form action="{{route('localization')}}" method="POST">
    @csrf
    <div class="flex items-center justify-center" role="group">
        <button type="submit" name="language" value="en" class="flex items-center justify-center px-4 py-2 text-sm font-semibold font-arial text-white bg-gray-700 rounded-l-lg hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
            {{__('welcome.en')}}
        </button>
        <button type="submit" name="language" value="mm" class="flex items-center justify-center px-4 py-2 text-sm font-semibold font-arial text-gray-700 bg-white rounded-r-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
            {{__('welcome.mm')}}
        </button>
      </div>

</form>
