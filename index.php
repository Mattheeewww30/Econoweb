
<?php 
    include 'header.php'; 
?>

  
  <!-- Sección Hero -->
    <section class="relative pt-32 pb-20 md:pt-40 md:pb-28 lg:pt-48 lg:pb-36 bg-econo-gray overflow-hidden">
        <!-- <video autoplay muted loop class="hero-video">

        <source src="https://assets.mixkit.co/videos/preview/mixkit-digital-animation-of-a-network-of-lines-13221-large.mp4" type="video/mp4">

        </video> -->
        <div class="container mx-auto px-6 relative z-10"> 
            <div class="max-w-3xl mx-auto text-center animate-on-scroll">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                    Tu Negocio Crece: Sitios Web de Alta Conversión, ¡Listos en 24-48 Horas! 
                    </h1>
                <p class="text-xl md:text-2xl text-gray-600 mb-10 max-w-2xl mx-auto"> Diseñamos sitios web económicos y potentes, optimizadas para un excelente posicionamiento y crecimiento. Impulsa tu presencia digital hoy.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="#precios" class="bg-black text-white px-8 py-4 rounded-md font-medium hover:bg-gray-800 transition duration-300 transform hover:scale-105">
                        Empieza tu Web Ahora
                    </a>
                    <a href="#portafolio" class="border-2 border-black px-8 py-4 rounded-md font-medium hover:bg-gray-100 transition duration-300 transform hover:scale-105">
                        Ver Portafolio
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Métricas -->
    <section id="metricas" class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Confía en Nuestros Resultados</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Nuestra trayectoria y resultados hablan por sí mismos, garantizando una experiencia web sin preocupaciones y un crecimiento constante para tu negocio.
                </p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center animate-on-scroll">
                    <div class="text-4xl md:text-5xl font-bold mb-2 count-up" data-target="95">0</div>
                    <p class="text-gray-600">Puntuación Google PageSpeed</p>
                </div>
                
                <div class="text-center animate-on-scroll">
                    <div class="text-4xl md:text-5xl font-bold mb-2 count-up" data-target="99">0</div>
                    <p class="text-gray-600">% de Uptime</p>
                </div>
                
                <div class="text-center animate-on-scroll">
                    <div class="text-4xl md:text-5xl font-bold mb-2 count-up" data-target="250">0</div>
                    <p class="text-gray-600">Clientes Atendidos</p>
                </div>
                
                <div class="text-center animate-on-scroll">
                    <div class="text-4xl md:text-5xl font-bold mb-2 count-up" data-target="24">0</div>
                    <p class="text-gray-600">/7 Soporte Técnico</p> 
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Servicios -->
    <section id="servicios" class="py-16 bg-econo-gray">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Nuestros Servicios</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Descubre cómo simplificamos la creación de tu presencia digital. Ofrecemos soluciones web completas y eficientes, diseñadas para que tu negocio brille online sin complicaciones.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white p-8 rounded-lg shadow-sm service-card transition duration-300 animate-on-scroll">
                    <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Desarrollo Web Express</h3>
                    <p class="text-gray-600">
                        Sitios web diseñados profesionalmente y entregados en 24-48 horas, optimizados para alta velocidad y eficiencia.
                    </p>
                </div>
                
                <div class="bg-white p-8 rounded-lg shadow-sm service-card transition duration-300 animate-on-scroll">
                    <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Hosting y Dominio</h3>
                    <p class="text-gray-600">
                        Hosting seguro y confiable con registro de dominio incluido. Nos encargamos de toda la configuración técnica.
                    </p>
                </div>
                
                <div class="bg-white p-8 rounded-lg shadow-sm service-card transition duration-300 animate-on-scroll">
                    <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Funcionalidades a Medida</h3>
                    <p class="text-gray-600">
                        Creamos soluciones personalizadas para tu negocio, desde e-commerce y membresías hasta cualquier funcionalidad avanzada que requieras.
                    </p>
                </div>
                
                <div class="bg-white p-8 rounded-lg shadow-sm service-card transition duration-300 animate-on-scroll">
                    <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Optimización SEO</h3>
                    <p class="text-gray-600">
                        Bases de SEO incorporadas para ayudar a tu sitio a posicionarse mejor en los resultados de búsqueda desde el primer día.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Portafolio -->
    <section id="portafolio" class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Soluciones para Cada Negocio</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Cada negocio es único. Por eso, diseñamos sitios web optimizados para diferentes sectores, enfocados en cumplir tus objetivos específicos y atraer a tus clientes ideales.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="portfolio-item overflow-hidden rounded-lg animate-on-scroll group">
                    <div class="overflow-hidden rounded-t-lg">
                        <img src="https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" 
                            alt="Sitio web de E-commerce para Tienda Boutique" 
                            class="w-full h-64 object-cover transition duration-500 group-hover:scale-105"
                            loading="lazy">
                    </div>
                    <div class="bg-white p-6 rounded-b-lg border border-gray-100">
                        <h3 class="text-xl font-bold mb-2">Tiendas Online (E-commerce)</h3>
                        <p class="text-gray-600 mb-4">Integramos carritos de compra, pasarelas de pago y gestión de productos para que vendas online 24/7.</p>
                        <a href="#precios" class="text-black font-medium hover:underline">Ver Características →</a>
                    </div>
                </div>
                
                <div class="portfolio-item overflow-hidden rounded-lg animate-on-scroll group">
                    <div class="overflow-hidden rounded-t-lg">
                        <img src="https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" 
                            alt="Sitio web corporativo para Firma de Abogados" 
                            class="w-full h-64 object-cover transition duration-500 group-hover:scale-105"
                            loading="lazy">
                    </div>
                    <div class="bg-white p-6 rounded-b-lg border border-gray-100">
                        <h3 class="text-xl font-bold mb-2">Sitios Corporativos y Profesionales</h3>
                        <p class="text-gray-600 mb-4">Creamos una presencia digital seria y confiable, ideal para consultores, abogados y empresas de servicios.</p>
                        <a href="#precios" class="text-black font-medium hover:underline">Ver Características →</a>
                    </div>
                </div>
                
                <div class="portfolio-item overflow-hidden rounded-lg animate-on-scroll group">
                    <div class="overflow-hidden rounded-t-lg">
                        <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" 
                            alt="Sitio web de restaurante para Restaurante Gourmet" 
                            class="w-full h-64 object-cover transition duration-500 group-hover:scale-105"
                            loading="lazy">
                    </div>
                    <div class="bg-white p-6 rounded-b-lg border border-gray-100">
                        <h3 class="text-xl font-bold mb-2">Sitios para Restaurantes y Cafés</h3>
                        <p class="text-gray-600 mb-4">Digitalizamos tu menú, gestionamos reservas en línea y mostramos tu galería de platos para atraer más clientes.</p>
                        <a href="#precios" class="text-black font-medium hover:underline">Ver Características →</a>
                    </div>
                </div>

            </div>
            
            <div class="text-center mt-12 animate-on-scroll">
                <a href="#precios" class="inline-block border-2 border-black px-8 py-3 rounded-md font-medium hover:bg-gray-100 transition duration-300">
                    Ver Nuestros Paquetes
                </a>
            </div>
        </div>
    </section>

    <!-- Sección de Testimonios -->
    <!-- <section id="testimonios" class="py-16 bg-econo-gray">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Historias de Éxito de Clientes</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    No te fíes solo de nuestra palabra. Esto es lo que dicen nuestros clientes.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"> -->
                <!-- Testimonio 1 -->
                <!-- <div class="bg-white p-8 rounded-lg shadow-sm testimonial-card animate-on-scroll">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 rounded-full bg-black flex items-center justify-center mr-4">
                            <span class="text-white font-bold">MC</span>
                        </div>
                        <div>
                            <h4 class="font-bold">María Camila</h4>
                            <p class="text-gray-600 text-sm">Dueña de Boutique</p>
                        </div>
                    </div>
                    <p class="text-gray-600">
                        "Econoweb entregó mi sitio de e-commerce en solo 36 horas. El diseño es hermoso y las ventas han aumentado un 40% desde el lanzamiento. Su equipo de soporte es increíblemente receptivo."
                    </p>
                </div> -->
                
                <!-- Testimonio 2 -->
                <!-- <div class="bg-white p-8 rounded-lg shadow-sm testimonial-card animate-on-scroll">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 rounded-full bg-black flex items-center justify-center mr-4">
                            <span class="text-white font-bold">JL</span>
                        </div>
                        <div>
                            <h4 class="font-bold">Juan López</h4>
                            <p class="text-gray-600 text-sm">Consultor</p>
                        </div>
                    </div>
                    <p class="text-gray-600">
                        "Como emprendedor solitario, necesitaba un sitio web asequible pero profesional rápidamente. Econoweb superó mis expectativas: el sitio parece premium y estuvo listo en menos de 48 horas."
                    </p>
                </div> -->
                
                <!-- Testimonio 3 -->
                <!-- <div class="bg-white p-8 rounded-lg shadow-sm testimonial-card animate-on-scroll">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 rounded-full bg-black flex items-center justify-center mr-4">
                            <span class="text-white font-bold">AS</span>
                        </div>
                        <div>
                            <h4 class="font-bold">Ana Sofía</h4>
                            <p class="text-gray-600 text-sm">Restauradora</p>
                        </div>
                    </div>
                    <p class="text-gray-600">
                        "El sistema de reservas online que Econoweb implementó ha transformado nuestro negocio. Ahora estamos completos la mayoría de las noches. La velocidad de entrega fue increíble para la calidad."
                    </p>
                </div>
            </div>
        </div> -->
    <!-- </section> -->

    <!-- Sección de Precios -->
    <section id="precios" class="py-16 bg-econo-gray">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Precios Simples y Transparentes</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Todo lo que necesitas para tener éxito online. Sin tarifas ocultas.
                </p>
                
                <div class="flex justify-center mt-6">
                    <div class="inline-flex items-center bg-gray-100 rounded-full p-1">
                        <button class="px-6 py-2 rounded-full font-medium bg-white shadow-sm">Mensual</button>
                        <button class="px-6 py-2 rounded-full font-medium text-gray-600">Anual (Ahorra 20%)</button>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <!-- Plan Básico -->
                <div class="border border-gray-200 rounded-lg p-8 animate-on-scroll bg-white">
                    <h3 class="text-xl font-bold mb-2">Básico</h3>
                    <p class="text-gray-600 mb-6">Perfecto para empezar</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold">$299</span>
                        <span class="text-gray-600">/ pago único</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Sitio Web de 5 Páginas</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Adaptable a Móviles</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Configuración SEO Básica</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Formulario de Contacto</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Entrega en 24-48 Horas</span>
                        </li>
                    </ul>
                    <a href="#contacto" class="block w-full bg-black text-white text-center py-3 rounded-md font-medium hover:bg-gray-800 transition">
                        Empezar
                    </a>
                </div>
                
                <!-- Plan de Negocios -->
                <div class="border-2 border-black rounded-lg p-8 relative animate-on-scroll transform hover:scale-105 transition duration-300 bg-white">
                    <div class="absolute top-0 right-0 bg-black text-white px-4 py-1 text-sm font-medium rounded-bl-lg">
                        Más Popular
                    </div>
                    <h3 class="text-xl font-bold mb-2">Negocios</h3>
                    <p class="text-gray-600 mb-6">Ideal para negocios en crecimiento</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold">$599</span>
                        <span class="text-gray-600">/ pago único</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Sitio Web de 10 Páginas</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Diseño Avanzado</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Optimización SEO</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>E-commerce Básico</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Entrega en 24-48 Horas</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>1 Año de Soporte</span>
                        </li>
                    </ul>
                    <a href="#contacto" class="block w-full bg-black text-white text-center py-3 rounded-md font-medium hover:bg-gray-800 transition">
                        Empezar
                    </a>
                </div>
                
                <!-- Plan Empresarial -->
                <div class="border border-gray-200 rounded-lg p-8 animate-on-scroll bg-white">
                    <h3 class="text-xl font-bold mb-2">Empresarial</h3>
                    <p class="text-gray-600 mb-6">Para necesidades empresariales avanzadas</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold">$999</span>
                        <span class="text-gray-600">/ pago único</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Páginas Ilimitadas</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Diseño Personalizado</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>E-commerce Avanzado</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Integración de Base de Datos</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Entrega en 24-48 Horas</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span>Soporte Prioritario</span>
                        </li>
                    </ul>
                    <a href="#contacto" class="block w-full bg-black text-white text-center py-3 rounded-md font-medium hover:bg-gray-800 transition">
                        Empezar
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Preguntas Frecuentes -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Preguntas Frecuentes</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Hemos recopilado las preguntas más comunes que nuestros clientes tienen. Encuentra respuestas rápidas y claras sobre nuestros servicios, procesos y lo que puedes esperar, para que inicies tu proyecto con total confianza.
                </p>
            </div>
            
            <div class="max-w-3xl mx-auto" itemscope itemtype="https://schema.org/FAQPage">
                <div class="mb-4 border-b border-gray-200 pb-4 accordion animate-on-scroll is-open"> <button class="flex justify-between items-center w-full text-left font-medium focus:outline-none accordion-btn">
                        <span itemprop="name">¿Qué tan rápido pueden entregar un sitio web?</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black transition-transform duration-300 accordion-icon rotate-180" viewBox="0 0 20 20" fill="currentColor"> <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div class="accordion-content mt-2 text-gray-600" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer" style="display: block;"> <div itemprop="text">
                            <p>Nuestro tiempo de entrega estándar es de <strong>24 a 48 horas</strong> para la mayoría de los proyectos, permitiéndote tener tu presencia online operativa sin demoras. Logramos esto a través de nuestro proceso optimizado, componentes pre-construidos y un equipo dedicado que trabaja por turnos. Los proyectos más complejos pueden tardar un poco más, pero siempre proporcionaremos un cronograma claro por adelantado.</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4 border-b border-gray-200 pb-4 accordion animate-on-scroll" itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
                    <button class="flex justify-between items-center w-full text-left font-medium focus:outline-none accordion-btn">
                        <span itemprop="name">¿Qué pasa si necesito cambios después de la entrega?</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black transition-transform duration-300 accordion-icon" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div class="accordion-content mt-2 text-gray-600" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                        <div itemprop="text">
                            <p>Incluimos 7 días de revisiones menores gratuitas después de la entrega. Después de ese período, ofrecemos planes de mantenimiento asequibles o cobramos tarifas por hora razonables para las actualizaciones. Todos nuestros sitios web vienen con sistemas de gestión de contenido fáciles de usar para que puedas realizar muchas actualizaciones de texto e imágenes tú mismo.</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4 border-b border-gray-200 pb-4 accordion animate-on-scroll" itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
                    <button class="flex justify-between items-center w-full text-left font-medium focus:outline-none accordion-btn">
                        <span itemprop="name">¿Proporcionan servicios de hosting y dominio?</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black transition-transform duration-300 accordion-icon" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div class="accordion-content mt-2 text-gray-600" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                        <div itemprop="text">
                            <p>Sí, podemos encargarnos de todos los aspectos de tu presencia online. Nuestros paquetes de hosting comienzan desde solo $10/mes e incluyen certificados SSL gratuitos, copias de seguridad diarias y una garantía de tiempo de actividad del 99.9%. Registraremos tu dominio (generalmente $15/año) y lo configuraremos todo por ti como parte de nuestro servicio.</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4 border-b border-gray-200 pb-4 accordion animate-on-scroll" itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
                    <button class="flex justify-between items-center w-full text-left font-medium focus:outline-none accordion-btn">
                        <span itemprop="name">¿Cómo funciona el proceso de diseño?</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black transition-transform duration-300 accordion-icon" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div class="accordion-content mt-2 text-gray-600" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                        <div itemprop="text">
                            <p>Después de que selecciones un paquete, te enviaremos un breve cuestionario para entender tu marca, objetivos y preferencias. Basado en tus respuestas, nuestros diseñadores crearán una maqueta personalizada en 12 horas. Una vez aprobada, desarrollamos el sitio completo. Tendrás oportunidades de dar tu opinión en los hitos clave.</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4 border-b border-gray-200 pb-4 accordion animate-on-scroll" itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
                    <button class="flex justify-between items-center w-full text-left font-medium focus:outline-none accordion-btn">
                        <span itemprop="name">¿Qué diferencia a Econoweb de otras agencias?</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black transition-transform duration-300 accordion-icon" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div class="accordion-content mt-2 text-gray-600" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                        <div itemprop="text">
                            <p>Tres cosas: velocidad, asequibilidad y calidad. Las agencias tradicionales tardan semanas o meses y cobran miles. Entregamos resultados profesionales en días a una fracción del costo, sin comprometer la calidad. Nuestro secreto es un proceso eficiente, un equipo talentoso y un enfoque en lo que realmente convierte a los visitantes en clientes.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Contacto -->
<section id="contacto" class="py-16 bg-econo-gray text-black">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">¿Listo para Empezar?</h2>
                <p class="text-xl text-gray-700 max-w-2xl mx-auto">
                    Estamos listos para escuchar tus ideas. Completa el formulario o utiliza cualquiera de nuestros canales de comunicación para empezar hoy mismo.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                
                <div class="animate-on-scroll">
                    <form class="space-y-6" action="enviar-formulario.php" method="POST">
                        <div>
                            <label for="name" class="block text-sm font-medium mb-1">Nombre</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" placeholder="Ej: María Camila"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-400"
                                required> 
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium mb-1">Correo Electrónico</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" placeholder="Ej: maria@ejemplo.com"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-400"
                                required> 
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium mb-1">Mensaje</label>
                            <textarea 
                                id="message" 
                                name="message" rows="4" 
                                placeholder="Hola, me gustaría cotizar un sitio web para mi negocio..."
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-400"
                                required></textarea> 
                        </div>
                        <button type="submit" class="w-full bg-black text-white px-6 py-3 rounded-md font-medium hover:bg-gray-800 transition">
                            Enviar Mensaje
                        </button>
                    </form>
                </div>
                
                <div class="animate-on-scroll">
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-black p-3 rounded-full mr-4 text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-medium">Escríbenos</h4>
                                <p class="text-gray-700"><a href="mailto:econoweb.co@gmail.com" class="hover:underline">econoweb.co@gmail.com</a></p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-black p-3 rounded-full mr-4 text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-medium">Llámanos</h4>
                                <p class="text-gray-700"><a href="tel:+573192918877" class="hover:underline">+57 319 291 8877</a></p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-black p-3 rounded-full mr-4 text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.886-.001 2.267.655 4.398 1.908 6.161l-1.317 4.843z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-medium">WhatsApp</h4>
                                <p class="text-gray-700">+57 319 291 8877</p>
                                <a href="https://wa.me/573192918877" target="_blank" rel="noopener noreferrer" class="inline-block mt-2 text-sm bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                                    Chatear Ahora
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
            </div>
    </section>

 <?php include 'footer.php'; ?>
    