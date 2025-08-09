@props(['title' => '¿Listo para empezar?', 'subtitle' => 'Cuéntame de tu proyecto y te propongo una solución.'])

<section id="contacto" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="mb-10 text-center">
        <h2 class="text-2xl md:text-3xl font-bold">{{ $title }}</h2>
        <p class="text-gray-600 mt-2">{{ $subtitle }}</p>
    </div>

    <form action="#" class="grid md:grid-cols-2 gap-4 bg-white p-6 border rounded-2xl shadow">
        <input type="text" placeholder="Nombre" class="border rounded px-3 py-2">
        <input type="email" placeholder="Email" class="border rounded px-3 py-2">
        <input type="text" placeholder="Empresa (opcional)" class="border rounded px-3 py-2 md:col-span-2">
        <textarea rows="4" placeholder="Cuéntame sobre tu proyecto"
                  class="border rounded px-3 py-2 md:col-span-2"></textarea>
        <button class="px-5 py-3 bg-black text-white rounded-lg md:col-span-2 hover:bg-gray-900">Enviar</button>
    </form>
</section>
