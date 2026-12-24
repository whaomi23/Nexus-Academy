@props(['articulo', 'sections'])

<div class="sticky top-24 mt-8">
    <!-- Table of Contents -->
    @include('NexusAcademy.admin.articulos.components.single.articulo-toc', ['articulo' => $articulo, 'sections' => $sections])

    <!-- Newsletter Image -->
    <div class="mb-6">
        <img src="{{ asset('image/education/image.png') }}" alt="Educación" style="border-radius: 15px;">
    </div>

</div>
