<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Rijas Suites - Premium residential suites offering luxury living in prime locations">
    <title>Rijas Suites - Globecon Construction</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dark': '#0a0a0a',
                        'darker': '#050505',
                        'platinum': '#E5E4E2',
                        'silver': '#C0C0C0',
                        'light-platinum': '#F8F8FF',
                        'charcoal': '#1a1a1a',
                        'slate': '#2d3748',
                        'luxury-gold': '#B8860B',
                        'warm-gray': '#424242'
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.8s ease-in-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        * {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }
        
        body {
            background: #050505;
            color: #f5f5f5;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #E5E4E2 0%, #B8860B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .glass-effect {
            background: rgba(15, 15, 15, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        
        .platinum-border {
            position: relative;
            background: linear-gradient(135deg, rgba(229, 228, 226, 0.1), rgba(192, 192, 192, 0.05));
            border: 1px solid transparent;
        }
        
        .platinum-border::before {
            content: '';
            position: absolute;
            top: -1px;
            left: -1px;
            right: -1px;
            bottom: -1px;
            background: linear-gradient(135deg, rgba(229, 228, 226, 0.3), rgba(229, 228, 226, 0));
            border-radius: inherit;
            z-index: -1;
        }
        
        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .image-overlay {
            background: linear-gradient(to top, rgba(5, 5, 5, 0.9) 0%, transparent 40%);
        }
        
        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(229, 228, 226, 0.3), transparent);
        }
        
        .stat-glow {
            box-shadow: 0 0 30px rgba(229, 228, 226, 0.1);
        }
        
        .text-glow {
            text-shadow: 0 0 20px rgba(229, 228, 226, 0.2);
        }
        
        .elegant-scrollbar::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        .elegant-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
        }
        
        .elegant-scrollbar::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #E5E4E2, #B8860B);
            border-radius: 4px;
        }
        
        .carousel-slide {
            flex: 0 0 auto;
            width: 100%;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>
<body class="bg-darker">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 py-4 px-6 glass-effect">
        <div class="container mx-auto">
            <div class="flex items-center justify-between">
                <a href="/" class="text-2xl font-bold text-white">
                    <span class="gradient-text">GLOBECON</span>
                </a>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-gray-300 hover:text-platinum transition-colors">Home</a>
                    <a href="{{ route('projects') }}" class="text-platinum font-semibold flex items-center">
                        <i class="fas fa-building mr-2"></i> Projects
                    </a>
                    <a href="/about" class="text-gray-300 hover:text-platinum transition-colors">About</a>
                    <a href="/contact" class="px-4 py-2 bg-luxury-gold text-dark font-semibold rounded-lg hover:bg-platinum transition-all hover-lift">
                        <i class="fas fa-envelope mr-2"></i> Contact
                    </a>
                </div>
            </div>
        </div>
    </nav>

    @php
    $title = 'Rijas Suites';
    $subtitle = 'Premium residential suites offering luxury living in a prime location with modern amenities and sophisticated design.';
    $heroImage = asset('images/projects/Rijas 2.jpg');
    
    $description = "Rijas Suites represents the pinnacle of modern residential living, combining elegant design with functional luxury. These premium suites offer residents a sophisticated lifestyle with attention to detail in every aspect of the living experience. Located in a prime area with excellent connectivity, Rijas Suites provides a perfect blend of comfort, convenience, and contemporary aesthetics. The development features thoughtfully designed interiors, high-quality finishes, and a range of amenities that cater to the needs of modern urban dwellers.";
    
    $highlights = [
      'Premium residential suites with luxury finishes',
      'Prime location with excellent connectivity',
      'Modern amenities and facilities',
      'Thoughtfully designed interiors',
      'Sophisticated architectural design'
    ];
    
    $gallery = [
      'images/projects/Rijas 2.jpg',
      'images/projects/Rijas 3.jpg',
      'images/projects/Rijas 4.jpg',
      'images/projects/Rijas 5.jpg',
      'images/projects/Rijas 6.jpg',
      'images/projects/Rijas 7.jpg',
      'images/projects/Rijas 8.jpg',
      'images/projects/Rijas 9.jpg',
      'images/projects/Rijas 10.jpg',
      'images/projects/Rijas 11.jpg',
      'images/projects/Rijas 12.jpg',
      'images/projects/Rijas 13.jpg',
      'images/projects/Rijas 14.jpg',
      'images/projects/Rijas 15.jpg',
      'images/projects/Rijas 16.jpg',
      'images/projects/Rijas 17.jpg',
      'images/projects/Rijas 18.jpg',
      'images/projects/Rijas 19.jpg',
    ];
    
    $features = [
      'Spacious living areas with premium flooring',
      'Modern kitchen with high-end appliances',
      'Luxurious bathrooms with quality fittings',
      'Ample storage solutions',
      'Balconies with scenic views',
      'Energy-efficient design',
      '24/7 security and concierge services',
      'Recreational facilities and swimming pool',
      'Landscaped gardens and outdoor spaces',
      'Underground parking facilities'
    ];
    
    $specifications = [
      'Project Type: Residential Suites',
      'Unit Types: 1, 2 & 3 Bedroom Apartments',
      'Total Area: Custom configurations available',
      'Status: Completed / Under Construction (based on phase)',
      'Handover: As per project timeline'
    ];
    
    $locationBenefits = [
      'Prime location with easy access to major highways',
      'Proximity to shopping malls and retail centers',
      'Close to educational institutions and healthcare facilities',
      'Access to public transportation',
      'Nearby recreational and entertainment options'
    ];
    @endphp

    <!-- Hero Section -->
    <section class="relative pt-20">
        <div class="relative min-h-screen">
            <!-- Hero Background -->
            <div class="absolute inset-0 overflow-hidden">
                <img src="{{ $heroImage }}" alt="{{ $title }}" 
                     class="w-full h-full object-cover scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-darker via-darker/80 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-darker/90 to-transparent"></div>
                <div class="absolute inset-0" style="background: radial-gradient(circle at 70% 30%, transparent 0%, #050505 70%);"></div>
            </div>
            
            <!-- Floating Elements -->
            <div class="absolute top-1/4 left-10 w-4 h-4 bg-platinum rounded-full animate-float opacity-30"></div>
            <div class="absolute bottom-1/3 right-20 w-6 h-6 bg-platinum/20 rounded-full animate-float animation-delay-1000 opacity-20"></div>
            
            <!-- Hero Content -->
            <div class="relative container mx-auto px-6 lg:px-8 min-h-screen flex items-center">
                <div class="max-w-4xl animate-fade-in">
                    <!-- Breadcrumb -->
                    <div class="mb-12">
                        <nav class="flex items-center space-x-3 text-gray-400">
                            <a href="/" class="hover:text-platinum transition-colors hover-lift">
                                <i class="fas fa-home mr-1"></i> Home
                            </a>
                            <i class="fas fa-chevron-right text-platinum/50 text-sm"></i>
                            <a href="{{ route('projects') }}" class="hover:text-platinum transition-colors hover-lift">
                                <i class="fas fa-building mr-1"></i> Projects
                            </a>
                            <i class="fas fa-chevron-right text-platinum/50 text-sm"></i>
                            <span class="text-platinum font-semibold">
                                <i class="fas fa-star mr-2"></i>{{ $title }}
                            </span>
                        </nav>
                    </div>
                    
                    <!-- Title & Subtitle -->
                    <h1 class="text-6xl lg:text-8xl font-black mb-8 leading-tight">
                        <span class="gradient-text">{{ $title }}</span>
                    </h1>
                    
                    <p class="text-2xl lg:text-3xl text-gray-300 mb-12 leading-relaxed max-w-3xl">
                        {{ $subtitle }}
                    </p>
                    
                    <!-- Quick Stats -->
                    <div class="flex flex-wrap gap-6 mb-16">
                        <div class="glass-effect rounded-2xl p-6 min-w-[200px] hover-lift stat-glow">
                            <div class="text-platinum text-sm font-semibold uppercase tracking-wider mb-2">
                                <i class="fas fa-home mr-2"></i>Project Type
                            </div>
                            <div class="text-4xl font-bold text-white">Luxury <span class="text-lg">Suites</span></div>
                        </div>
                        <div class="glass-effect rounded-2xl p-6 min-w-[200px] hover-lift stat-glow">
                            <div class="text-platinum text-sm font-semibold uppercase tracking-wider mb-2">
                                <i class="fas fa-door-open mr-2"></i>Unit Types
                            </div>
                            <div class="text-4xl font-bold text-white">1-3 <span class="text-lg">Bedrooms</span></div>
                        </div>
                        <div class="glass-effect rounded-2xl p-6 min-w-[200px] hover-lift stat-glow">
                            <div class="text-platinum text-sm font-semibold uppercase tracking-wider mb-2">
                                <i class="fas fa-check-circle mr-2"></i>Status
                            </div>
                            <div class="text-4xl font-bold text-white">Premium</div>
                        </div>
                    </div>
                    
                    <!-- Scroll Indicator -->
                    <div class="animate-bounce absolute bottom-12 left-1/2 transform -translate-x-1/2">
                        <a href="#overview" class="text-platinum hover:text-light-platinum transition-colors">
                            <i class="fas fa-chevron-down text-2xl"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="py-20">
        <!-- Overview Section -->
        <section id="overview" class="container mx-auto px-6 lg:px-8 mb-24 animate-slide-up">
            <div class="max-w-6xl mx-auto">
                <div class="flex items-center mb-12">
                    <div class="w-24 h-1 bg-gradient-to-r from-platinum to-transparent mr-6"></div>
                    <h2 class="text-5xl font-bold text-white">
                        <span class="gradient-text">Elegant</span> Living Spaces
                    </h2>
                </div>
                
                <div class="glass-effect rounded-3xl p-10 mb-16 platinum-border">
                    <p class="text-xl text-gray-300 leading-relaxed mb-8">
                        {{ $description }}
                    </p>
                    
                    <!-- Highlight Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                        <div class="text-center p-6">
                            <div class="text-5xl font-bold text-platinum mb-2">3</div>
                            <div class="text-gray-400 uppercase text-sm tracking-wider">Bedroom Types</div>
                        </div>
                        <div class="text-center p-6">
                            <div class="text-5xl font-bold text-platinum mb-2">18+</div>
                            <div class="text-gray-400 uppercase text-sm tracking-wider">Luxury Amenities</div>
                        </div>
                        <div class="text-center p-6">
                            <div class="text-5xl font-bold text-platinum mb-2">24/7</div>
                            <div class="text-gray-400 uppercase text-sm tracking-wider">Premium Services</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <section class="container mx-auto px-6 lg:px-8 mb-24">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-5xl font-bold text-white mb-4">
                        <span class="gradient-text">Luxury</span> Interiors
                    </h2>
                    <p class="text-xl text-gray-400 max-w-3xl mx-auto">
                        Experience sophisticated living through our meticulously designed interiors and premium finishes
                    </p>
                </div>

                <!-- Large Main Gallery -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                    @if(isset($gallery[0]))
                    <div class="relative overflow-hidden rounded-3xl hover-lift group">
                        <div class="aspect-[16/10] overflow-hidden">
                            <img src="{{ asset($gallery[0]) }}" 
                                 alt="Rijas Suites Main View"
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000">
                        </div>
                        <div class="absolute inset-0 image-overlay flex items-end p-10">
                            <div>
                                <div class="text-platinum text-sm font-semibold uppercase tracking-wider mb-2">Featured Interior</div>
                                <h3 class="text-3xl font-bold text-white">Elegant Living Space</h3>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @if(isset($gallery[1]))
                    <div class="relative overflow-hidden rounded-3xl hover-lift group">
                        <div class="aspect-[16/10] overflow-hidden">
                            <img src="{{ asset($gallery[1]) }}" 
                                 alt="Rijas Suites Kitchen"
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000">
                        </div>
                        <div class="absolute inset-0 image-overlay flex items-end p-10">
                            <div>
                                <div class="text-platinum text-sm font-semibold uppercase tracking-wider mb-2">Modern Kitchen</div>
                                <h3 class="text-3xl font-bold text-white">Premium Finishes</h3>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Auto-Sliding Carousel -->
                <div class="mb-12">
                    <div class="relative overflow-hidden rounded-3xl glass-effect">
                        <div class="flex overflow-x-auto elegant-scrollbar pb-4" id="carousel">
                            @foreach(array_slice($gallery, 2, 8) as $image)
                            <div class="carousel-slide flex-shrink-0 w-80 mx-2">
                                <div class="aspect-video overflow-hidden rounded-2xl">
                                    <img src="{{ asset($image) }}" 
                                         alt="Rijas Suites Gallery"
                                         class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="absolute top-1/2 left-4 transform -translate-y-1/2">
                            <button onclick="scrollCarousel(-1)" class="w-12 h-12 rounded-full bg-black/50 hover:bg-black/80 transition-colors flex items-center justify-center text-platinum">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                        </div>
                        <div class="absolute top-1/2 right-4 transform -translate-y-1/2">
                            <button onclick="scrollCarousel(1)" class="w-12 h-12 rounded-full bg-black/50 hover:bg-black/80 transition-colors flex items-center justify-center text-platinum">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Grid Gallery -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach(array_slice($gallery, 10) as $index => $image)
                    <div class="relative overflow-hidden rounded-2xl hover-lift group cursor-pointer">
                        <div class="aspect-square overflow-hidden">
                            <img src="{{ asset($image) }}" 
                                 alt="Rijas Suites Gallery {{ $index + 11 }}"
                                 class="w-full h-full object-cover transform group-hover:scale-125 transition-transform duration-700">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <div class="text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                <div class="text-xs font-semibold text-platinum mb-1">View {{ $index + 11 }}</div>
                                <div class="font-medium">Rijas Suites</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Gallery Stats -->
                <div class="mt-12 glass-effect rounded-2xl p-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-2xl font-bold text-white mb-2">Gallery Collection</h4>
                            <p class="text-gray-400">{{ count($gallery) }} High-resolution Images</p>
                        </div>
                        <button class="px-6 py-3 bg-platinum text-dark font-bold rounded-lg hover:bg-light-platinum transition-all hover-lift" onclick="openLightbox(0)">
                            <i class="fas fa-expand mr-2"></i> View Full Gallery
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features & Highlights -->
        <section class="container mx-auto px-6 lg:px-8 mb-24">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                    <!-- Features -->
                    <div class="lg:col-span-2">
                        <div class="mb-12">
                            <h2 class="text-5xl font-bold text-white mb-8">
                                <span class="gradient-text">Premium</span> Features
                            </h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                @foreach($features as $feature)
                                <div class="glass-effect rounded-2xl p-8 hover-lift">
                                    <div class="flex items-start">
                                        <div class="w-12 h-12 bg-platinum/10 rounded-xl flex items-center justify-center mr-4">
                                            <i class="fas fa-check text-platinum text-lg"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-xl font-bold text-white mb-2">{{ $feature }}</h4>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Highlights -->
                        <div>
                            <h2 class="text-5xl font-bold text-white mb-8">
                                <span class="gradient-text">Project</span> Highlights
                            </h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                @foreach($highlights as $index => $highlight)
                                <div class="platinum-border rounded-2xl p-8 hover-lift">
                                    <div class="w-16 h-16 bg-platinum/10 rounded-2xl flex items-center justify-center mb-6">
                                        @if($index == 0)
                                        <i class="fas fa-gem text-platinum text-2xl"></i>
                                        @elseif($index == 1)
                                        <i class="fas fa-map-marker-alt text-platinum text-2xl"></i>
                                        @elseif($index == 2)
                                        <i class="fas fa-swimming-pool text-platinum text-2xl"></i>
                                        @elseif($index == 3)
                                        <i class="fas fa-paint-roller text-platinum text-2xl"></i>
                                        @else
                                        <i class="fas fa-building text-platinum text-2xl"></i>
                                        @endif
                                    </div>
                                    <h3 class="text-2xl font-bold text-white mb-4">{{ $highlight }}</h3>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="sticky top-32 space-y-8">
                            <!-- Specifications -->
                            <div class="platinum-border rounded-3xl p-8">
                                <h3 class="text-2xl font-bold text-white mb-6">
                                    <i class="fas fa-clipboard-list text-platinum mr-3"></i>Specifications
                                </h3>
                                <div class="space-y-6">
                                    @foreach($specifications as $spec)
                                    <div>
                                        <div class="text-sm text-gray-400 mb-1">{{ explode(':', $spec)[0] }}</div>
                                        <div class="text-lg font-semibold text-white">{{ explode(':', $spec)[1] }}</div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Location Benefits -->
                            <div class="glass-effect rounded-3xl p-8">
                                <h3 class="text-2xl font-bold text-white mb-6">
                                    <i class="fas fa-map-marked-alt text-platinum mr-3"></i>Location Benefits
                                </h3>
                                <div class="space-y-4">
                                    @foreach($locationBenefits as $benefit)
                                    <div class="flex items-start">
                                        <i class="fas fa-check text-platinum/70 mt-1 mr-3"></i>
                                        <span class="text-gray-300">{{ $benefit }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- CTA Card -->
                            <div class="bg-gradient-to-br from-platinum/20 to-transparent rounded-3xl p-8 border border-platinum/30">
                                <h3 class="text-2xl font-bold text-white mb-4">Schedule a Viewing</h3>
                                <p class="text-gray-300 mb-6">
                                    Experience luxury living firsthand. Book a private tour of Rijas Suites today.
                                </p>
                                <a href="/contact" 
                                   class="w-full inline-flex items-center justify-center px-6 py-4 bg-platinum text-dark font-bold rounded-xl hover:bg-light-platinum transition-all duration-300 hover-lift shadow-lg">
                                    <i class="fas fa-calendar-alt mr-3"></i>Book Appointment
                                </a>
                            </div>

                            <!-- Back to Projects -->
                            <div class="glass-effect rounded-3xl p-8">
                                <h4 class="text-xl font-bold text-white mb-4">Explore More</h4>
                                <p class="text-gray-400 mb-6">
                                    Discover our diverse portfolio of premium residential projects.
                                </p>
                                <a href="{{ route('projects') }}" 
                                   class="inline-flex items-center text-platinum font-semibold hover:text-light-platinum transition-colors group">
                                    <i class="fas fa-arrow-left mr-3"></i> View All Projects
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Divider -->
        <div class="section-divider my-20"></div>

        <!-- Luxury Living Stats -->
        <section class="container mx-auto px-6 lg:px-8 mb-24">
            <div class="max-w-6xl mx-auto text-center">
                <h2 class="text-5xl font-bold text-white mb-16">
                    <span class="gradient-text">Luxury</span> Living Experience
                </h2>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="p-8">
                        <div class="text-6xl font-bold text-platinum mb-4 text-glow">100%</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Premium Finishes</div>
                    </div>
                    <div class="p-8">
                        <div class="text-6xl font-bold text-platinum mb-4 text-glow">24/7</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Security & Services</div>
                    </div>
                    <div class="p-8">
                        <div class="text-6xl font-bold text-platinum mb-4 text-glow">18+</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Modern Amenities</div>
                    </div>
                    <div class="p-8">
                        <div class="text-6xl font-bold text-platinum mb-4 text-glow">3</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Unit Types Available</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-charcoal py-16">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div>
                    <h3 class="text-2xl font-bold text-white mb-6">
                        <span class="gradient-text">GLOBECON</span>
                    </h3>
                    <p class="text-gray-400 mb-6">
                        Crafting exceptional living spaces with attention to detail and premium quality.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-slate hover:bg-platinum transition-colors flex items-center justify-center">
                            <i class="fab fa-linkedin-in text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate hover:bg-platinum transition-colors flex items-center justify-center">
                            <i class="fab fa-instagram text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate hover:bg-platinum transition-colors flex items-center justify-center">
                            <i class="fab fa-facebook-f text-white"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold text-white mb-6">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="/" class="text-gray-400 hover:text-platinum transition-colors">Home</a></li>
                        <li><a href="{{ route('projects') }}" class="text-gray-400 hover:text-platinum transition-colors">Projects</a></li>
                        <li><a href="/services" class="text-gray-400 hover:text-platinum transition-colors">Services</a></li>
                        <li><a href="/about" class="text-gray-400 hover:text-platinum transition-colors">About Us</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold text-white mb-6">Contact Info</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt text-platinum mr-3"></i>
                            Prime Locations
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone text-platinum mr-3"></i>
                            +971 4 123 4567
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-platinum mr-3"></i>
                            info@globecon.com
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold text-white mb-6">Exclusive Updates</h4>
                    <p class="text-gray-400 mb-4">Subscribe for premium project updates</p>
                    <div class="flex">
                        <input type="email" placeholder="Your email" 
                               class="bg-slate text-white px-4 py-3 rounded-l-lg flex-grow focus:outline-none focus:ring-2 focus:ring-platinum">
                        <button class="bg-platinum text-dark px-4 rounded-r-lg hover:bg-light-platinum transition-colors">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="pt-8 border-t border-slate text-center text-gray-500">
                <p>© {{ date('Y') }} Globecon Construction. All rights reserved. | Rijas Suites - Premium Residential Living</p>
            </div>
        </div>
    </footer>

    <!-- Lightbox Modal -->
    <div id="lightboxModal" class="fixed inset-0 bg-black/95 z-50 hidden items-center justify-center p-4">
        <div class="relative max-w-6xl max-h-[90vh]">
            <img id="lightboxImage" class="max-h-[80vh] object-contain rounded-lg">
            <button onclick="closeLightbox()" class="absolute top-4 right-4 text-2xl text-white hover:text-platinum">
                <i class="fas fa-times"></i>
            </button>
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-4">
                <button onclick="prevImage()" class="w-10 h-10 rounded-full bg-black/50 hover:bg-black/80 flex items-center justify-center text-white">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button onclick="nextImage()" class="w-10 h-10 rounded-full bg-black/50 hover:bg-black/80 flex items-center justify-center text-white">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            <div class="absolute bottom-4 right-4 text-white">
                <span id="imageCounter"></span>
            </div>
        </div>
    </div>

    <!-- Back to Top -->
    <button id="backToTop" class="fixed bottom-8 right-8 w-12 h-12 bg-platinum text-dark rounded-full shadow-lg hover:bg-light-platinum transition-all hover-lift hidden">
        <i class="fas fa-chevron-up"></i>
    </button>

    <script>
        let currentImageIndex = 0;
        const galleryImages = @json($gallery);
        
        function scrollCarousel(direction) {
            const carousel = document.getElementById('carousel');
            const scrollAmount = 320; // Width of card + margin
            carousel.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
        }
        
        function openLightbox(index) {
            currentImageIndex = index;
            document.getElementById('lightboxModal').classList.remove('hidden');
            document.getElementById('lightboxModal').classList.add('flex');
            updateLightboxImage();
        }
        
        function closeLightbox() {
            document.getElementById('lightboxModal').classList.add('hidden');
            document.getElementById('lightboxModal').classList.remove('flex');
        }
        
        function updateLightboxImage() {
            const image = document.getElementById('lightboxImage');
            const counter = document.getElementById('imageCounter');
            image.src = '{{ asset("") }}' + galleryImages[currentImageIndex];
            counter.textContent = `${currentImageIndex + 1} / ${galleryImages.length}`;
        }
        
        function nextImage() {
            currentImageIndex = (currentImageIndex + 1) % galleryImages.length;
            updateLightboxImage();
        }
        
        function prevImage() {
            currentImageIndex = (currentImageIndex - 1 + galleryImages.length) % galleryImages.length;
            updateLightboxImage();
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            // Back to top button
            const backToTop = document.getElementById('backToTop');
            
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    backToTop.classList.remove('hidden');
                } else {
                    backToTop.classList.add('hidden');
                }
            });
            
            backToTop.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
            
            // Auto-scroll carousel
            const carousel = document.getElementById('carousel');
            let isScrolling = false;
            
            function autoScrollCarousel() {
                if (isScrolling) return;
                
                isScrolling = true;
                const scrollAmount = 320;
                const maxScroll = carousel.scrollWidth - carousel.clientWidth;
                
                if (carousel.scrollLeft >= maxScroll - 10) {
                    // Reset to start
                    carousel.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    // Scroll right
                    carousel.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                }
                
                setTimeout(() => {
                    isScrolling = false;
                }, 1000);
            }
            
            // Start auto-scroll every 4 seconds
            setInterval(autoScrollCarousel, 4000);
            
            // Click on gallery images to open lightbox
            document.querySelectorAll('.group.cursor-pointer').forEach((item, index) => {
                item.addEventListener('click', () => {
                    openLightbox(index + 10); // Offset for main images
                });
            });
            
            // Keyboard navigation for lightbox
            document.addEventListener('keydown', (e) => {
                const lightbox = document.getElementById('lightboxModal');
                if (!lightbox.classList.contains('hidden')) {
                    if (e.key === 'Escape') {
                        closeLightbox();
                    } else if (e.key === 'ArrowRight') {
                        nextImage();
                    } else if (e.key === 'ArrowLeft') {
                        prevImage();
                    }
                }
            });
            
            // Close lightbox when clicking outside
            document.getElementById('lightboxModal').addEventListener('click', (e) => {
                if (e.target === document.getElementById('lightboxModal')) {
                    closeLightbox();
                }
            });
        });
    </script>
</body>
</html>