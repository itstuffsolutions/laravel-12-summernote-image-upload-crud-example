<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel 12 Summernote Image Upload CRUD Example - ItStuffSolutions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
   <style>
   /* Fix fullscreen covering issue */
        .note-editor.note-frame.fullscreen {
        z-index: 999 !important;   /* ensure it sits above everything */
        position: fixed !important;
        top: 0; left: 0; right: 0; bottom: 0;
        width: 100% !important;
        height: 100% !important;
        background: #fff;           /* optional: white background */
        }

        .note-editor.note-frame .note-toolbar {
            background-color: #f8f9fa;   /* light gray like Bootstrap navbar */
            border-bottom: 1px solid #dee2e6;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem 0.375rem 0 0; /* rounded corners top only */
        }
        .note-editor.note-frame .note-statusbar {
            border-top: 1px solid #dee2e6;
        }

        /* Fix Summernote modal header for Bootstrap 5 */
        .note-modal .modal-header {
            padding: 0.75rem 1rem;
            background-color: #f8f9fa;  /* light background like toolbar */
            border-bottom: 1px solid #dee2e6;
            border-top-left-radius: 0.375rem;
            border-top-right-radius: 0.375rem;
        }

        .note-modal .modal-title {
            font-weight: 500;
            font-size: 1rem;
            color: #212529;  /* Bootstrap text color */
        }

        .note-modal .btn-close {
            padding: 0.25rem 0.5rem;
            margin: -0.25rem -0.5rem -0.25rem auto;
        }
   </style>
</head>

<body>
    <div class="container my-4">
      <div class="row justify-content-center">
        <div class="col-md-10 ">
         @yield('content')
        </div>
     </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script>
        $(document).ready(function() {
            let deletedImages = [];
            $('#editor').summernote({  
                 placeholder: 'Write here...',
                 tabsize: 2,
                 height: 420 , 
                 dialogsInBody: true,            
            
                 popover: {
                    image: [
                    ['image', ['resizeFull', 'resizeHalf', 'resizeQuarter', 'resizeNone']],
                    ['float', ['floatLeft', 'floatRight', 'floatNone']],
                    ['remove', ['removeMedia']] // Ensure 'removeMedia' is included
                    ],
                    link: [
                        ['link', ['linkDialogShow', 'unlink']]
                    ],
                    table: [
                        ['add', ['addRowDown', 'addRowUp', 'addColLeft', 'addColRight']],
                        ['delete', ['deleteRow', 'deleteCol', 'deleteTable']]
                    ],
                    air: [
                        ['color', ['color']],
                        ['font', ['bold', 'underline', 'clear']],
                        ['para', ['ul', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture']]
                    ]
                
              },
              
                 callbacks: {
                    
                        onInit: function() {
                    // Fix dismiss attributes for Bootstrap 5
                    $('.note-modal [data-dismiss="modal"]')
                        .attr('data-bs-dismiss', 'modal')
                        .removeAttr('data-dismiss');
                    },
                   onImageUpload: function(image) 
                       {
                   
        
                         var sizeKB = image[0]['size'] / 1000;
        
                         var tmp_pr = 0;
        
                         if(sizeKB > 200){
        
                            tmp_pr = 1;
        
                            alert("pls, select less then 200kb image.");
        
                         }
        
                         if(image[0]['type'] != 'image/jpeg' && image[0]['type'] != 'image/png'){
        
                            tmp_pr = 1;
        
                            alert("pls, select png or jpg image.");
        
                         }
        
                         if(tmp_pr == 0){
        
                             var file = image[0];
        
                             var reader = new FileReader();
        
                            reader.onloadend = function() {
        
                                var image = $('<img>').attr('src',  reader.result);
        
                                $('#editor').summernote("insertNode", image[0]);
        
                            }
                           
                           reader.readAsDataURL(file);
        
                         }
        
                    },
                   @stack('scripts') 
                    
        
                  },
        
                
            });
        
            $("#blog").validate({
              ignore: [], // Do not ignore hidden fields (so Summernote is validated)
                rules: {
                    title: { required: true },
                    description:  { required: true }
                },
                messages: {
                    title: { required: "Please enter a title" },
                    description:  { required: "Please enter the description content" }
                },
               errorElement: 'div',
               errorClass: 'invalid-feedback',
                highlight: function(element) {
                    $(element).closest('.form-group').addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).closest('.form-group').removeClass('is-invalid');
                },
                  // Optional: Custom error placement for Summernote
                errorPlacement: function(error, element) {
                    if (element.hasClass('summernote')) {
                        error.insertAfter(element.siblings('.note-editor'));
                         error.addClass('d-block');
                    } else {
                        error.insertAfter(element);
                    }
                },
                

                
        
          });


        });
    </script>

</body>

</html>