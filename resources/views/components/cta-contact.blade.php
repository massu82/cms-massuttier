@props(['title' => '¿Listo para empezar?', 'subtitle' => 'Cuéntame de tu proyecto y te propongo una solución.'])

<section id="contacto" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16"
         x-data="contactForm()"
         x-init="init()"
>
    <div class="mb-10 text-center">
        <h2 class="text-2xl md:text-3xl font-bold">{{ $title }}</h2>
        <p class="text-gray-600 mt-2">{{ $subtitle }}</p>
    </div>

    <!-- Toast de éxito -->
    <div x-show="toast" x-transition
         class="mb-4 p-4 rounded-lg bg-green-100 text-green-800"
         x-text="toast"
         x-cloak></div>

    <form @submit.prevent="submit"
          class="grid md:grid-cols-2 gap-4 bg-white p-6 border rounded-2xl shadow">

        @csrf
        <!-- Honeypot anti-spam -->
        <input type="text" name="website" x-model="form.website" class="hidden" tabindex="-1" autocomplete="off"
               aria-hidden="true">

        <div>
            <input type="text" name="nombre" x-model.trim="form.nombre" @input="validate('nombre')"
                   placeholder="Nombre" class="border rounded px-3 py-2 w-full">
            <template x-if="errors.nombre">
                <p class="text-sm text-red-600 mt-1" x-text="errors.nombre"></p>
            </template>
        </div>

        <div>
            <input type="email" name="email" x-model.trim="form.email" @input="validate('email')"
                   placeholder="Email" class="border rounded px-3 py-2 w-full">
            <template x-if="errors.email">
                <p class="text-sm text-red-600 mt-1" x-text="errors.email"></p>
            </template>
        </div>

        <div class="md:col-span-2">
            <input type="text" name="empresa" x-model.trim="form.empresa"
                   placeholder="Empresa (opcional)" class="border rounded px-3 py-2 w-full">
        </div>

        <div class="md:col-span-2">
            <textarea name="mensaje" rows="4" x-model.trim="form.mensaje" @input="validate('mensaje')"
                      placeholder="Cuéntame sobre tu proyecto" class="border rounded px-3 py-2 w-full"></textarea>
            <template x-if="errors.mensaje">
                <p class="text-sm text-red-600 mt-1" x-text="errors.mensaje"></p>
            </template>
        </div>

        <button type="submit"
                class="px-5 py-3 bg-black text-white rounded-lg md:col-span-2 hover:bg-gray-900 disabled:opacity-60 disabled:cursor-not-allowed inline-flex items-center justify-center gap-2"
                :disabled="loading || !isValidForm()">
            <svg x-show="loading" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"/>
                <path class="opacity-75" d="M4 12a8 8 0 018-8" stroke="currentColor" stroke-width="4"/>
            </svg>
            <span x-text="loading ? 'Enviando...' : 'Enviar'"></span>
        </button>
    </form>

    <script>
        function contactForm() {
            return {
                csrf: document.querySelector('meta[name=csrf-token]')?.content || '{{ csrf_token() }}',
                endpoint: '{{ route('contact.send') }}',
                loading: false,
                toast: '',
                form: {
                    nombre: '',
                    email: '',
                    empresa: '',
                    mensaje: '',
                    website: '' // honeypot
                },
                errors: {
                    nombre: null,
                    email: null,
                    mensaje: null
                },
                init() {
                    // nada especial por ahora
                },
                validate(field) {
                    // Validación ligera en vivo
                    if (field === 'nombre') {
                        this.errors.nombre = this.form.nombre.length ? null : 'El nombre es obligatorio.';
                    }
                    if (field === 'email') {
                        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        this.errors.email = re.test(this.form.email) ? null : 'Email inválido.';
                    }
                    if (field === 'mensaje') {
                        this.errors.mensaje = this.form.mensaje.length ? null : 'El mensaje es obligatorio.';
                    }
                },
                isValidForm() {
                    // Reglas mínimas
                    return this.form.nombre.length && this.form.mensaje.length &&
                        /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email);
                },
                async submit() {
                    this.loading = true;
                    this.toast = '';
                    // limpiar errores previos
                    this.errors = {nombre: null, email: null, mensaje: null};

                    try {
                        const res = await fetch(this.endpoint, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf
                            },
                            body: JSON.stringify(this.form)
                        });

                        if (res.status === 422) {
                            const data = await res.json();
                            // mapea errores de Laravel
                            for (const k in data.errors) {
                                this.errors[k] = Array.isArray(data.errors[k]) ? data.errors[k][0] : data.errors[k];
                            }
                            return;
                        }

                        if (!res.ok) {
                            throw new Error('Error al enviar. Intenta de nuevo.');
                        }

                        const data = await res.json();
                        this.toast = data.message || 'Tu mensaje fue enviado con éxito. Revisa tu correo para confirmar.';
                        // reset form
                        this.form.nombre = '';
                        this.form.email = '';
                        this.form.empresa = '';
                        this.form.mensaje = '';
                        this.form.website = '';
                    } catch (e) {
                        this.toast = 'Ocurrió un problema al enviar el formulario.';
                        console.error(e);
                    } finally {
                        this.loading = false;
                        // Oculta toast luego de 6s
                        setTimeout(() => this.toast = '', 6000);
                    }
                }
            }
        }
    </script>
</section>
