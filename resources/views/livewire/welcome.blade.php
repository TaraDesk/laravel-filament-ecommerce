<x-slot:title>
    Welcome to Taras Store
</x-slot>

<main class="h-screen w-screen flex flex-col relative">
    <nav class="bg-white border-gray-200 border-b">
        <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
            <div class="flex items-center space-x-3">
                <img src="/images/logo.webp" class="h-8" alt="Taras Logo" />
            </div>
            <div class="hidden md:flex md:gap-6">
                <button data-toggle="login-modal" class="cursor-pointer text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-4 py-2 text-center">
                    Sign In
                </button>
                <button data-toggle="register-modal" class="cursor-pointer text-green-700 bg-white border border-green-700 hover:bg-green-50 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-4 py-2 text-center">
                    Sign Up
                </button>
            </div>
        </div>
    </nav>
    
    <section class="bg-white flex-1 flex flex-col justify-center items-center">
        <div class="max-w-screen-lg text-center px-4 py-24">
            <h1 class="mb-4 text-4xl font-extrabold tracking-tight leading-none text-gray-900 md:text-5xl">
                Discover Your Unique Style at Taras Store
            </h1>
            <p class="mb-8 text-lg font-normal text-gray-500 lg:text-xl sm:px-16 lg:px-48">
                Explore a wide range of clothing, pants, shoes, and accessories curated just for you. Shop effortlessly and express your style — all from the comfort of your home.
            </p>
            <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0">
                <button data-toggle="login-modal" class="cursor-pointer inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300">
                    <i class="fas fa-shopping-bag me-2"></i>
                    Start Shopping
                </button>
                <button data-toggle="register-modal" class="cursor-pointer py-3 px-5 sm:ms-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-green-700 focus:z-10 focus:ring-4 focus:ring-gray-100 inline-flex items-center justify-center">
                    <i class="fas fa-user-plus me-2"></i>
                    Join Now
                </button>  
            </div>                      
        </div>
    </section>
    
    <livewire:auth.login />

    <livewire:auth.register />
</main>