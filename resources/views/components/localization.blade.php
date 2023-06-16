<form action="{{route('localization')}}" method="POST" class="flex items-center">
    @csrf
    <div class="relative inline-block">
        <select name="language" id="language" class="appearance-none py-2 px-3 rounded-full border-green-800 bg-green-900 text-white text-sm font-arial focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600">
            <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>{{__('welcome.en')}}</option>
            <option value="mm" {{ app()->getLocale() === 'mm' ? 'selected' : '' }}>{{__('welcome.mm')}}</option>
        </select>
    </div>
    <button type="submit" class="bg-blue-600 text-sm font-arial hover:bg-blue-700 text-white font-semibold py-2 px-3 rounded-full flex items-center ml-2">
        <span class="mr-1">{{__('welcome.switch')}}</span>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16">
            <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5H3z"/>
            <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0z"/>
        </svg>
    </button>
</form>
