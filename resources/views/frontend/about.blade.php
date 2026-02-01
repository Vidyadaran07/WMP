@extends('layouts.frontend')

@section('title', 'About Us - WMP Creative Agency')

@section('content')
<!-- Page Hero -->
<section class="bg-gradient-to-br from-blue-600 to-blue-900 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-6">About WMP Creative Agency</h1>
        <p class="text-xl md:text-2xl text-blue-100 max-w-3xl mx-auto">
            Leading website design and software development company dedicated to transforming your digital presence
        </p>
    </div>
</section>

<!-- Company Story Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Story</h2>
        </div>
        <div class="max-w-4xl mx-auto prose prose-lg">
            <p class="text-gray-700 mb-6">
                WMP Creative Agency was founded with a vision to help businesses thrive in the digital world. We combine creativity, technical expertise, and strategic thinking to deliver solutions that not only look great but drive real results for our clients.
            </p>
            <p class="text-gray-700 mb-6">
                Over the years, we've worked with businesses of all sizes across various industries, from startups to established enterprises. Our team of talented designers, developers, and digital marketers collaborate closely with each client to understand their unique needs and deliver customized solutions.
            </p>
            <p class="text-gray-700">
                We believe in building long-term partnerships with our clients, providing ongoing support and continuously adapting to the ever-changing digital landscape. Our commitment to excellence and innovation has made us a trusted partner for businesses looking to achieve their digital goals.
            </p>
        </div>
    </div>
</section>

<!-- Values/Why Choose Us Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Why Choose Us</h2>
            <p class="text-xl text-gray-600">What sets us apart from the rest</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Value 1 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Quality</h3>
                <p class="text-gray-600">
                    We deliver high-quality work that meets and exceeds your expectations. Every project is handled with attention to detail and a commitment to excellence.
                </p>
            </div>

            <!-- Value 2 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Innovation</h3>
                <p class="text-gray-600">
                    We stay at the forefront of technology trends and use cutting-edge tools and methodologies to deliver innovative solutions that give you a competitive edge.
                </p>
            </div>

            <!-- Value 3 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Customer-Focused</h3>
                <p class="text-gray-600">
                    Your success is our success. We take time to understand your business, goals, and challenges to provide solutions that truly meet your needs.
                </p>
            </div>

            <!-- Value 4 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Timely Delivery</h3>
                <p class="text-gray-600">
                    We respect deadlines and deliver projects on time without compromising on quality. We keep you informed throughout the development process.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-bold mb-6">Ready to Work with Us?</h2>
        <p class="text-xl mb-8 text-blue-100 max-w-2xl mx-auto">
            Let's discuss how we can help your business grow and succeed in the digital world.
        </p>
        <a href="{{ route('contact') }}" class="bg-white text-blue-600 px-8 py-4 rounded-md hover:bg-gray-100 transition font-semibold text-lg inline-block">
            Get In Touch
        </a>
    </div>
</section>
@endsection

