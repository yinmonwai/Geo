<x-app-layout>
    <x-slot name="header">
        {{-- <h2 class="textanime font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Company Information') }}
        </h2> --}}
        <div>
            @vite('resources/js/user/detail/detail.js')
        </div>
        @if (session('message'))
            <div id="detail-msg" class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Info</span>
                <div class="ml-3 text-sm font-arial">
                    {{session('message')}}
                </div>
                <button type="button" id="detail-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
            </div>
        @endif
    </x-slot>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('detail.invest_data') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __("detail.fill_idata") }}
                        </p>
                    </header>
                    @if ($profile->terminate == 1)
                        <div class="flex p-2 rounded-lg bg-yellow-400 text-white w-1/6 mb-1" role="alert">
                            <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                            <span class="sr-only">Info</span>
                            <div class="ml-1 text-sm font-arial font-semibold">
                                <p>{{__('investorprofile.already_terminate')}}</p>
                            </div>
                        </div>
                    @endif
                    <form method="post" action="{{ route('detail.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('patch')
                        <div class="max-w-full mx-auto">
                            <div class="flex flex-wrap -mx-2">
                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                        {{__('detail.e_plan')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="environment_management_plan" :value="__('detail.e_plan_label')" />
                                        <select id="environment_management_plan" name="environment_management_plan" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="IEE"  @if ($profile->environment_management_plan == 'IEE') selected @endif>IEE</option>
                                            <option value="EMP"  @if ($profile->environment_management_plan == 'EMP') selected @endif>EMP</option>
                                            <option value="EIA"  @if ($profile->environment_management_plan == 'EIA') selected @endif>EIA</option>
                                            <option value="Notification 85"  @if ($profile->environment_management_plan == 'Notification 85') selected @endif>Notification 85</option>
                                        </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('environment_management_plan')" />
                                </div>

                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="environment_plan" :value="__('detail.completion')" />
                                        <select id="environment_plan" name="environment_plan" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="0"  @if ($profile->environment_plan == 0) selected @endif>No</option>
                                            <option value="1"  @if ($profile->environment_plan == 1) selected @endif>Yes</option>
                                        </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('environment_plan')" />
                                </div>

                                <div class="w-full md:w-1/3 px-2 mt-2 hidden enplan_letterno">
                                    <x-input-label for="environment_letterNo" :value="__('detail.letter_no')" />
                                    <x-text-input id="environment_letterNo" name="environment_letterNo" type="text" class="w-full validated_input" :value="old('environment_letterNo', $profile?->environment_letterNo)" required autocomplete="environment_letterNo" />
                                    <x-input-error class="mt-2" :messages="$errors->get('environment_letterNo')" />
                                </div>

                                <div class="w-full md:w-1/3 px-2 mt-2 hidden enplan_date">
                                    <x-input-label for="environment_plan_date" :value="__('detail.e_plan_date')" />
                                    <x-text-input id="environment_plan_date" name="environment_plan_date" type="date" class="w-full" :value="old('environment_plan_date', $profile?->environment_plan_date)" required autocomplete="environment_plan_date" />
                                    <x-input-error class="mt-2" :messages="$errors->get('environment_plan_date')" />
                                </div>

                                <div id="enviromental_manage_plan_div" class="px-2 w-full md:w-1/3 mt-2">
                                    <x-input-label for="enviromental_manage_plan_attach" :value="__('detail.attachment')" />
                                    <div class="flex items-center">
                                        <input id="enviromental_manage_plan_attach" name="enviromental_manage_plan_attach" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" accept="application/pdf">
                                        @if ($profile->enviromental_manage_plan_attach)
                                            <a href="{{asset('/storage/'.$profile->enviromental_manage_plan_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>

                                    <x-input-error class="mt-2" :messages="$errors->get('enviromental_manage_plan_attach')" />
                                </div>

                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                        {{__('detail.indus_reg')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="industry_reg" :value="__('detail.indus_reg_label')" />
                                        <select id="industry_reg" name="industry_reg" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="0"  @if ($profile->industry_reg == 0) selected @endif>No</option>
                                            <option value="1"  @if ($profile->industry_reg == 1) selected @endif>Yes</option>
                                        </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('industry_reg')" />
                                </div>

                                <div id="industry_reg_attach_div" class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="indusry_reg_attach" :value="__('detail.attachment')" />
                                    <div class="flex items-center">
                                        <input id="indusry_reg_attach" name="indusry_reg_attach" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" accept="application/pdf">
                                        @if ($profile->indusry_reg_attach)
                                            <a href="{{asset('/storage/'.$profile->indusry_reg_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>

                                    <x-input-error class="mt-2" :messages="$errors->get('indusry_reg_attach')" />
                                </div>

                                <div class="w-full md:w-1/2 px-2 mt-2 hidden ind_reg_no">
                                    <x-input-label for="industry_reg_no" :value="__('detail.indus_reg_no')" />
                                    <x-text-input id="industry_reg_no" name="industry_reg_no" type="text" class="w-full validated_input" :value="old('industry_reg_no', $profile?->industry_reg_no)" required autocomplete="industry_reg_no" />
                                    <x-input-error class="mt-2" :messages="$errors->get('industry_reg_no')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2 hidden ind_reg_date">
                                    <x-input-label for="industry_reg_date" :value="__('detail.indus_reg_date')" />
                                    <x-text-input id="industry_reg_date" name="industry_reg_date" type="date" class="w-full" :value="old('industry_reg_date', $profile?->industry_reg_date)" required autocomplete="industry_reg_date" />
                                    <x-input-error class="mt-2" :messages="$errors->get('industry_reg_date')" />
                                </div>
                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                        {{__('detail.cons_permit')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="construct_permit" :value="__('detail.cons_permit_label')" />
                                        <select id="construct_permit" name="construct_permit" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="0"  @if ($profile->construct_permit == 0) selected @endif>No</option>
                                            <option value="1"  @if ($profile->construct_permit == 1) selected @endif>Yes</option>
                                        </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('construct_permit')" />
                                </div>
                                <div id="construct_permit_attach" class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="construct_permit_attach" :value="__('detail.cons_permit_attach')" />
                                    <div class="flex items-center">
                                        <input id="construct_permit_attach" name="construct_permit_attach" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" accept="application/pdf">
                                        @if ($profile->construct_permit_attach)
                                            <a href="{{asset('/storage/'.$profile->construct_permit_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                        {{__('detail.cons_bcc')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="construct_BCC" :value="__('detail.cons_bcc_label')" />
                                        <select id="construct_BCC" name="construct_BCC" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="0"  @if ($profile->construct_BCC == 0) selected @endif>No</option>
                                            <option value="1"  @if ($profile->construct_BCC == 1) selected @endif>Yes</option>
                                        </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('construct_BCC')" />
                                </div>
                                <div id="construct_attach_div" class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="construct_bcc_attach" :value="__('detail.cons_bcc_attach')" />
                                    <div class="flex items-center">
                                        <input id="construct_bcc_attach" name="construct_bcc_attach" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" accept="application/pdf">
                                        @if ($profile->construct_bcc_attach)
                                            <a href="{{asset('/storage/'.$profile->construct_bcc_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                        {{__('detail.fire_ins')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="fire_insurance" :value="__('detail.fire_ins_label')" />
                                        <select id="fire_insurance" name="fire_insurance" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="0"  @if ($profile->fire_insurance == 0) selected @endif>No</option>
                                            <option value="1"  @if ($profile->fire_insurance == 1) selected @endif>Yes</option>
                                        </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('fire_insurance')" />
                                </div>
                                <div id="fire_insu_attach_div" class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="fire_insu_attach" :value="__('detail.attachment')" />
                                    <div class="flex items-center">
                                        <input id="fire_insu_attach" name="fire_insu_attach" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" accept="application/pdf">
                                        @if ($profile->fire_insu_attach)
                                            <a href="{{asset('/storage/'.$profile->fire_insu_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>

                                    <x-input-error class="mt-2" :messages="$errors->get('fire_insu_attach')" />
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2 hidden fire_ins">
                                    <x-input-label for="fire_insurance_com" :value="__('detail.fire_ins_com')" />
                                    <x-text-input id="fire_insurance_com" name="fire_insurance_com" type="text" class="mt-1 validated_input" :value="old('fire_insurance_com', $profile?->fire_insurance_com)" required autocomplete="fire_insurance_com" />
                                    <x-input-error class="mt-1" :messages="$errors->get('fire_insurance_com')" />
                                </div>
                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                        {{__('detail.muni_license')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="municipal_business_license" :value="__('detail.muni_license_label')" />
                                        <select id="municipal_business_license" name="municipal_business_license" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="0"  @if ($profile->municipal_business_license == 0) selected @endif>No</option>
                                            <option value="1"  @if ($profile->municipal_business_license == 1) selected @endif>Yes</option>
                                        </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('municipal_business_license')" />
                                </div>

                                <div id="municipal_attach_div" class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="municipal_attach" :value="__('detail.attachment')" />
                                    <div class="flex items-center">
                                        <input id="municipal_attach" name="municipal_attach" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" accept="application/pdf">
                                        @if ($profile->municipal_attach)
                                            <a href="{{asset('/storage/'.$profile->municipal_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>

                                    <x-input-error class="mt-1" :messages="$errors->get('municipal_attach')" />
                                </div>

                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                        {{__('detail.ex/im_license')}}
                                    </h4>
                                </div>

                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="export_import_license" :value="__('detail.ex/im_license_label')" />
                                        <select id="export_import_license" name="export_import_license" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="0"  @if ($profile->export_import_license == 0) selected @endif>No</option>
                                            <option value="1"  @if ($profile->export_import_license == 1) selected @endif>Yes</option>
                                        </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('export_import_license')" />
                                </div>

                                <div id="export_inport_attach_div" class="export_inport_attach_div w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="export_inport_attach" :value="__('detail.attachment')" />
                                    <div class="flex items-center">
                                        <input id="export_inport_attach" name="export_inport_attach" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" accept="application/pdf">
                                        @if ($profile->export_inport_attach)
                                            <a href="{{asset('/storage/'.$profile->export_inport_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                    <x-input-error class="mt-1" :messages="$errors->get('export_inport_attach')" />
                                </div>

                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                        {{__('detail.fire_rec')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="fire_recommendation" :value="__('detail.fire_s_rec')" />
                                        <select id="fire_recommendation" name="fire_recommendation" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="0"  @if ($profile->fire_recommendation == 0) selected @endif>No</option>
                                            <option value="1"  @if ($profile->fire_recommendation == 1) selected @endif>Yes</option>
                                        </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('fire_recommendation')" />
                                </div>

                                <div id="recommendation_attach_div" class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="recommendation_attach" :value="__('detail.attachment')" />
                                    <div class="flex items-center">
                                        <input id="recommendation_attach" name="recommendation_attach" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" accept="application/pdf">
                                        @if ($profile->recommendation_attach)
                                            <a href="{{asset('/storage/'.$profile->recommendation_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                    <x-input-error class="mt-1" :messages="$errors->get('recommendation_attach')" />
                                </div>

                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                        {{__('detail.hotel_license')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="hotel_license_complete" :value="__('detail.hotel_license_rec')" />
                                        <select id="hotel_license_complete" name="hotel_license_complete" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                            <option value="0"  @if ($profile->hotel_license_complete == 0) selected @endif>No</option>
                                            <option value="1"  @if ($profile->hotel_license_complete == 1) selected @endif>Yes</option>
                                        </select>
                                    <x-input-error class="mt-1" :messages="$errors->get('hotel_license_complete')" />
                                </div>

                                <div id="hotel_license_attach_div" class="w-full md:w-1/2 px-2 mt-2">
                                    <x-input-label for="hotel_license_attach" :value="__('detail.attachment')" />
                                    <div class="flex items-center">
                                        <input id="hotel_license_attach" name="hotel_license_attach" type="file" class="block w-full text-sm border rounded-lg cursor-pointer text-gray-700 focus:outline-none bg-white border-gray-300 placeholder-gray-400 mt-1 font-arial" accept="application/pdf">
                                        @if ($profile->hotel_license_attach)
                                            <a href="{{asset('/storage/'.$profile->hotel_license_attach)}}" class="ml-2 bg-[#2112ff] hover:bg-blue-600 text-white px-3 py-2 rounded-full text-sm transition duration-300 ease-in-out">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                    <x-input-error class="mt-1" :messages="$errors->get('hotel_license_attach')" />
                                </div>

                            </div>
                            @if($profile->commercial_date)
                                <p class=" mt-4 font-arial font-semibold text-sm text-greenprimary">
                                    {{ __("detail.c_date_title") }}
                                </p>
                                <div class="flex flex-wrap -mx-2">
                                    <div class="w-full md:w-1/2 px-2 mt-2">
                                        <x-input-label for="commercial_last_date" :value="__('detail.l_c_date')" />
                                        <x-text-input id="commercial_last_date" name="commercial_last_date" type="date" class="w-full" :value="old('commercial_last_date', $profile?->commercial_last_date)" required autocomplete="commercial_last_date" />
                                        <x-input-error class="mt-2" :messages="$errors->get('commercial_last_date')" />
                                    </div>
                                    <div class="w-full md:w-1/2 px-2 mt-2 flex">
                                        <div class="w-2/5">
                                            <x-input-label for="export_times" :value="__('detail.e_times')" />
                                            <x-text-input id="export_times" name="export_times" type="number" class="w-full validated_input" :value="old('export_times', $profile?->export_times)" required autocomplete="export_times" />
                                            <x-input-error class="mt-2" :messages="$errors->get('export_times')" />
                                        </div>
                                        <div class="w-3/5 ml-1.5">
                                            <x-input-label for="export_price" :value="__('detail.e_amount')" />
                                            <div class="flex mt-1">
                                                <input type="number"  id="export_price" name="export_price" min='0' class="text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 shadow-sm rounded-l-md validated_input" required autocomplete="export_price" value="{{old('export_price', $profile?->export_price)}}">
                                                {{-- <x-text-input id="export_price" name="export_price" type="number" class="w-full validated_input" :value="old('export_price', $profile?->export_price)" required autocomplete="export_price" /> --}}
                                                <span class="inline-flex items-center px-3 text-sm bg-gray-900 border border-gray-300 rounded-r-lg focus:border-greenprimary focus:ring-lime-600 shadow-sm">
                                                    <p class="text-white font-arial">
                                                        USD
                                                    </p>
                                                </span>
                                            </div>
                                            <x-input-error class="mt-2" :messages="$errors->get('export_price')" />
                                        </div>
                                    </div>
                                    <div class="w-full md:w-1/2 px-2 mt-2 flex">
                                        <div class="w-2/5">
                                            <x-input-label for="import_times" :value="__('detail.i_times')" />
                                            <x-text-input id="import_times" name="import_times" type="number" class="w-full validated_input" :value="old('import_times', $profile?->import_times)" required autocomplete="import_times" />
                                            <x-input-error class="mt-2" :messages="$errors->get('import_times')" />
                                        </div>
                                        <div class="w-3/5 ml-1.5">
                                            <x-input-label for="import_price" :value="__('detail.i_amount')" />
                                            <div class="flex mt-1">
                                                <input type="number"  id="import_price" name="import_price" min='0' class="text-sm block w-full font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 shadow-sm rounded-l-md validated_input" required autocomplete="import_price" value="{{old('import_price', $profile?->import_price)}}">
                                                {{-- <x-text-input id="import_price" name="import_price" type="number" class="w-full validated_input" :value="old('import_price', $profile?->import_price)" required autocomplete="import_price" /> --}}
                                                <span class="inline-flex items-center px-3 text-sm bg-gray-900 border border-gray-300 rounded-r-lg focus:border-greenprimary focus:ring-lime-600 shadow-sm">
                                                    <p class="text-white font-arial">
                                                        USD
                                                    </p>
                                                </span>
                                            </div>
                                            <x-input-error class="mt-2" :messages="$errors->get('import_price')" />
                                        </div>
                                    </div>
                                    {{-- <div class="w-full md:w-1/2 px-2 mt-2">
                                        <x-input-label for="currency_id" :value="__('detail.currency')" />
                                            <select id="currency_id" name="currency_id" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                                <option value="">Select Currency</option>
                                                @foreach ($currencies as $currency)
                                                    <option value="{{$currency->id}}" @if($profile->currency_id == $currency->id) selected @endif>{{$currency->name}}</option>
                                                @endforeach
                                            </select>
                                        <x-input-error class="mt-1" :messages="$errors->get('currency_id')" />
                                    </div> --}}
                                    {{-- <div class="w-full md:w-1/2 px-2 mt-2">
                                        <x-input-label for="business_system_type" :value="__('detail.bs_type')" />
                                            <select id="business_system_type" name="business_system_type" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                                <option value="0"  @if ($profile->business_system_type == 0) selected @endif>Direct</option>
                                                <option value="1"  @if ($profile->business_system_type == 1) selected @endif>Sub-Contract</option>
                                            </select>
                                        <x-input-error class="mt-1" :messages="$errors->get('business_system_type')" />
                                    </div> --}}
                                    <div class="w-full md:w-1/2 px-2 mt-2">
                                        <x-input-label for="export_type" :value="__('detail.product_type')" />
                                        <span class="text-red-600 text-xs">({{ __('detail.fill_p_type') }})</span>
                                        <x-text-input id="export_type" name="export_type" type="text" class="w-full validated_input" :value="old('export_type', $profile?->export_type)" required autocomplete="export_type" />
                                        <x-input-error class="mt-2" :messages="$errors->get('export_type')" />
                                    </div>
                                    <div class="w-full md:w-1/2 px-2 mt-2">
                                        <x-input-label for="received_letter_brandname" :value="__('detail.brand')" />
                                        <x-text-input id="received_letter_brandname" name="received_letter_brandname" type="text" class="w-full validated_input" :value="old('received_letter_brandname', $profile?->received_letter_brandname)" required autocomplete="received_letter_brandname" />
                                        <x-input-error class="mt-2" :messages="$errors->get('received_letter_brandname')" />
                                    </div>
                                    <div class="w-full md:w-1/2 px-2 mt-2">
                                        <x-input-label for="commercial_company_name" :value="__('detail.buyer_com_name')" />
                                        <x-text-input id="commercial_company_name" name="commercial_company_name" type="text" class="w-full validated_input" :value="old('commercial_company_name', $profile?->commercial_company_name)" required autocomplete="commercial_company_name" />
                                        <x-input-error class="mt-2" :messages="$errors->get('commercial_company_name')" />
                                    </div>
                                    <div class="w-full md:w-1/2 px-2 mt-2">
                                        <x-input-label for="commercial_country_id" :value="__('detail.buyer_coun_name')" />
                                            <select id="commercial_country_id" name="commercial_country_id" class="w-full text-sm mt-1 p-2 block font-arial border-gray-300 bg-white text-gray-700 focus:border-greenprimary focus:ring-lime-600 rounded-md shadow-sm" required>
                                                <option value="">Select your Country</option>
                                                @foreach ($countries as $country)
                                                    <option value="{{$country->id}}" @if($profile->commercial_country_id == $country->id) selected @endif>{{$country->name}}</option>
                                                @endforeach
                                            </select>
                                        <x-input-error class="mt-1" :messages="$errors->get('commercial_country_id')" />
                                    </div>
                                </div>
                            @endif
                            <p class="mt-5 font-arial mb-4 font-semibold text-sm text-greenprimary">
                                {{ __("detail.l_f_labours") }}
                            </p>
                            <div class="flex flex-wrap -mx-2">
                                <div class="w-full md:w-full px-2 mt-2">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                        {{__('detail.number_local')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/6 px-2 mt-1">
                                    <x-input-label for="proposal_local" :value="__('detail.proposal')" />
                                    <x-text-input name="proposal_local" type="number" id="proposal_local" class="w-full validated_input" :value="old('name', $profile?->proposal_local)" required autocomplete="proposal_local" />
                                    <x-input-error class="mt-2" :messages="$errors->get('proposal_local')" />
                                </div>
                                <div class="w-full md:w-1/6 px-2 mt-1">
                                    <x-input-label for="local_increased" :value="__('detail.increase')" />
                                    <x-text-input name="local_increased" type="number" id="local_increased" class="w-full validated_input" :value="old('local_increased', $profile?->local_increased)" required autocomplete="local_increased" />
                                    <x-input-error class="mt-2" :messages="$errors->get('local_increased')" />
                                </div>
                                <div class="w-full md:w-1/6 px-2 mt-1">
                                    <x-input-label for="proposal_total" :value="__('detail.total')" />
                                    <x-text-input name="proposal_total" type="text" id="proposal_total" disabled class="w-full validated_input" :value="old('proposal_total', $profile?->proposal_local + $profile?->local_increased)" required autocomplete="proposal_total" />
                                    <x-input-error class="mt-2" :messages="$errors->get('proposal_total')" />
                                </div>
                                <div class="w-full md:w-1/6 px-2 mt-1">
                                    <x-input-label for="local_appointed_male" :value="__('detail.a_male')" />
                                    <x-text-input name="local_appointed_male" type="number" id="local_appointed_male" class="w-full validated_input" :value="old('name', $profile?->local_appointed_male)" required autocomplete="local_appointed_male" />
                                    <x-input-error class="mt-2" :messages="$errors->get('local_appointed_male')" />
                                </div>
                                <div class="w-full md:w-1/6 px-2 mt-1">
                                    <x-input-label for="local_appointed_female" :value="__('detail.a_female')" />
                                    <x-text-input name="local_appointed_female" type="number" id="local_appointed_female" class="w-full validated_input" :value="old('local_appointed_female', $profile?->local_appointed_female)" required autocomplete="local_appointed_female" />
                                    <x-input-error class="mt-2" :messages="$errors->get('local_appointed_female')" />
                                </div>
                                <div class="w-full md:w-1/6 px-2 mt-1">
                                    <x-input-label for="local_appointed_total" :value="__('detail.a_total')" />
                                    <x-text-input type="text" id="local_appointed_total" class="w-full bg-gray-300 validated_input" :value="old('local_appointed_total', $profile?->local_labour_female + $profile?->local_labour_male)" disabled autocomplete="local_appointed_total" />
                                    <x-input-error class="mt-2" :messages="$errors->get('local_appointed_total')" />
                                </div>
                                <div class="w-full md:w-full px-2 mt-5">
                                    <h4 class="text-sm italic uppercase font-semibold text-green-600 font-arial">
                                       {{__('detail.number_foreign')}}
                                    </h4>
                                </div>
                                <div class="w-full md:w-1/6 px-2 mt-1">
                                    <x-input-label for="proposal_foreign" :value="__('detail.proposal')" />
                                    <x-text-input name="proposal_foreign" type="number" id="proposal_foreign" class="w-full validated_input" :value="old('name', $profile?->proposal_foreign)" required autocomplete="proposal_foreign" />
                                    <x-input-error class="mt-2" :messages="$errors->get('proposal_foreign')" />
                                </div>
                                <div class="w-full md:w-1/6 px-2 mt-1">
                                    <x-input-label for="foreign_increased" :value="__('detail.increase')" />
                                    <x-text-input name="foreign_increased" type="number" id="foreign_increased" class="w-full validated_input" :value="old('foreign_increased', $profile?->foreign_increased)" required autocomplete="foreign_increased" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_increased')" />
                                </div>
                                <div class="w-full md:w-1/6 px-2 mt-1">
                                    <x-input-label for="foreign_proposal_total" :value="__('detail.total')" />
                                    <x-text-input name="foreign_proposal_total" type="text" id="foreign_proposal_total" disabled class="w-full validated_input" :value="old('foreign_proposal_total', $profile?->proposal_foreign + $profile?->foreign_increased)" required autocomplete="foreign_proposal_total" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_proposal_total')" />
                                </div>
                                <div class="w-full md:w-1/6 px-2 mt-1">
                                    <x-input-label for="foreign_appointed_male" :value="__('detail.a_male')" />
                                    <x-text-input name="foreign_appointed_male" type="number" id="foreign_appointed_male" class="w-full validated_input" :value="old('name', $profile?->foreign_appointed_male)" required autocomplete="foreign_appointed_male" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_appointed_male')" />
                                </div>
                                <div class="w-full md:w-1/6 px-2 mt-1">
                                    <x-input-label for="foreign_appointed_female" :value="__('detail.a_female')" />
                                    <x-text-input name="foreign_appointed_female" type="number" id="foreign_appointed_female" class="w-full validated_input" :value="old('foreign_appointed_female', $profile?->foreign_appointed_female)" required autocomplete="foreign_appointed_female" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_appointed_female')" />
                                </div>
                                <div class="w-full md:w-1/6 px-2 mt-1">
                                    <x-input-label for="foreign_appointed_total" :value="__('detail.a_total')" />
                                    <x-text-input type="text" id="foreign_appointed_total" class="w-full bg-gray-300 validated_input" :value="old('foreign_appointed_total', $profile?->foreign_director_female + $profile?->foreign_director_male)" disabled autocomplete="foreign_appointed_total" />
                                    <x-input-error class="mt-2" :messages="$errors->get('foreign_appointed_total')" />
                                </div>
                            </div>
                            <div class="flex mt-5">
                                <x-primary-button>{{ __('buttons.save') }}</x-primary-button>
                            </div>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 mt-4">
        <div id="appointedlabour-del-msg" class="flex p-4 rounded-lg bg-green-50 text-green-800" style="display: none;" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div class="ml-3 text-sm font-arial appointedlabour_del_alert">
            </div>
            <button type="button" id="appointedlabour-del-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#dash-msg" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('detail.appointed') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __("detail.appointed_fill_amend_info") }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input type="search" name="appointedlabourInput" id="appointedlabourInput" class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" placeholder="{{__('buttons.search')}}">
                            <button type="submit" id="appointedlabourSearch" class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </form>
                    </div>
                    @include('user.detail.appointedlabour_table')
                    @push('modal')
                        @include('user.detail.appointedlabour_modal')
                        @include('rejectmodal.appointedlabour', [
                            'message' => __('reject_approvemodal.dash_del'),
                        ]);
                    @endpush
                </section>
            </div>
        </div>
    </div>

    {{-- General Amend --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div id="general_amend_del_msg" class="flex p-4 rounded-lg bg-green-50 text-green-800" style="display: none;" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div class="ml-3 text-sm font-arial general_amend_del_alert">
            </div>
            <button type="button" id="general_amend_alert_close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#dash-msg" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('detail.g_amend') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __("detail.g_information") }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input type="search" name="generalAmend" id="generalAmendInput" class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" placeholder="{{__('buttons.search')}}">
                            <button type="submit" id="generalAmendSearch" class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </form>
                    </div>
                    @include('user.detail.generalAmend_table')
                    @push('modal')
                        @include('user.detail.generalAmend_modal')
                        @include('rejectmodal.generalAmend', [
                            'message' => __('reject_approvemodal.dash_del'),
                        ]);
                    @endpush
                </section>
            </div>
        </div>
    </div>

    {{-- Raw Material List --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div id="raw_del_msg" class="flex p-4 rounded-lg bg-green-50 text-green-800" style="display: none;" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div class="ml-3 text-sm font-arial raw_del_alert">
            </div>
            <button type="button" id="raw_alert_close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('detail.raw') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __("detail.raw_info") }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input type="search" name="raw" id="raw_input" class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" placeholder="{{__('buttons.search')}}">
                            <button type="submit" id="raw_search" class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </form>
                    </div>
                    @include('user.detail.raw_table')
                    @push('modal')
                        @include('user.detail.raw_modal')
                        @include('rejectmodal.raw_reject', [
                            'message' => __('reject_approvemodal.dash_del'),
                        ]);
                    @endpush
                </section>
            </div>
        </div>
    </div>

    {{-- Product List --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div id="product_del_msg" class="flex p-4 rounded-lg bg-green-50 text-green-800" style="display: none;" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div class="ml-3 text-sm font-arial product_del_alert">
            </div>
            <button type="button" id="product_alert_close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#dash-msg" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border-2 border-neutral-300">
            <div class="p-6 text-gray-100">
                <section>
                    <header>
                        <h2 class="text-lg font-semibold font-arial text-gray-700 mb-1">
                            {{ __('detail.product') }}
                        </h2>
                        <p class="mb-4 font-arial font-semibold text-sm text-greenprimary">
                            {{ __("detail.product_info") }}
                        </p>
                    </header>
                    <div class="relative w-72">
                        <form>
                            <input type="search" name="product" id="product_input" class="validated_input block p-2.5 w-full font-arial z-20 text-sm rounded-lg border bg-white border-gray-300 placeholder-gray-900 text-gray-700 focus:border-greenprimary" placeholder="{{__('buttons.search')}}">
                            <button type="submit" id="product_search" class="absolute top-0 right-0 p-2.5 text-sm font-medium rounded-r-lg border focus:ring-1 focus:outline-none bg-greenprimary hover:bg-green-700 focus:ring-green-700">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </form>
                    </div>
                    @include('user.detail.product_table')
                    @push('modal')
                        @include('user.detail.product_modal')
                        @include('rejectmodal.product_reject', [
                            'message' => __('reject_approvemodal.dash_del'),
                        ]);
                    @endpush
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
