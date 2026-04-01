<!DOCTYPE html>
<html lang="en">

<head>
    {{-- chama o componente --}}
    <x-header />
    <title>Dashboard</title>
    
</head>

<!-- <body id="page-top"> -->
<body id="page-top" class="d-flex flex-column min-vh-100">

    <!-- Page Wrapper -->
     <!-- <div id="wrapper" class="d-flex"> -->
    <div id="wrapper" class="d-flex flex-grow-1">

        {{-- chama o componente --}}
        <x-side-bar />

        <!-- Content Wrapper -->
         <!-- <div id="content-wrapper" class="d-flex flex-column min-vh-100"> -->
        <div id="content-wrapper" class="d-flex flex-column flex-grow-1">

            <!-- Main Content -->
            <div id="content" class="flex-fill">

                {{-- chama o componente --}}
                <x-navbar />

                {{-- Aqui é onde o conteúdo de cada página vai ser exibido, o $slot é uma variável que recebe o conteúdo do componente pai, ou seja, do layout.blade.php --}}
                {{$slot}}

            </div>
           
            <!-- End of Main Content -->

            {{-- chama o componente --}}
            <x-footer />
            
        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    {{-- chama o componente --}}
    <x-modal />
    
    {{-- chama o componente --}}
    <x-script />

</body>

</html>

