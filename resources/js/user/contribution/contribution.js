$(document).ready(function(){
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $(document).on('click', '#contribution_save', () => {
        let form = document.getElementById('contribution_attach_form');
        let formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/contribution_attach_create',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                $('#contribution_attach_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                    <button type="button" id="contri_attach_close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
                `);
                $('#contribution_attach_error').html('');
                $('#contribution_attach_form')[0].reset();
                capital_attach_render();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#contribution_attach_message').html('');
                    $('#contribution_attach_error').html(`
                        <div class="flex p-4 rounded-lg bg-red-50 text-red-800" role="alert">
                            <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                            <span class="sr-only">Info</span>
                            <div class="ml-3 text-sm font-arial">
                                ${errorResponse.message}
                            </div>
                            <button type="button" id="contri_attach_close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            </button>
                        </div>
                    `);
                }
                else {
                    console.log('Error occurred:', textStatus, errorThrown);
                }
            }
        });
    });

    $(document).on('click', '#contri_attach_close', () => {
        $('#contribution_attach_message, #contribution_attach_error').html('');
    });

    $('#refresh_contribution_attach').on('click', () => {
        capital_attach_render();
    });

    function capital_attach_render(){
        $.ajax({
            method: 'GET',
            url: '/fetch-capital_attach',
            success: function (res) {
                $('#contribution_attach_wrapper').html(res);
            }
        });
    }

})
