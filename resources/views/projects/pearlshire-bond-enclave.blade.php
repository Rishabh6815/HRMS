<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pearlshire - Bond Enclave - Premium commercial development representing next-generation architectural craftsmanship">
    <title>Pearlshire - Bond Enclave | Globecon Construction</title>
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
        
        .gold-glow {
            box-shadow: 0 0 30px rgba(184, 134, 11, 0.15);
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
    $title = 'Pearlshire - Bond Enclave';
    $subtitle = 'Premium residential suites offering luxury living with modern amenities and sophisticated design.';
    $heroImage = asset('images/projects/Front View.jpg');
    
    $description = "Pearlshire – Bond Enclave represents the pinnacle of luxury residential living, combining elegant architectural design with exceptional craftsmanship. These premium suites offer residents a sophisticated lifestyle with meticulous attention to detail in every aspect of the living experience. Located in a prime area with excellent connectivity, Pearlshire Bond Enclave provides a perfect blend of comfort, convenience, and contemporary aesthetics. The development features thoughtfully designed interiors, high-quality finishes, and a comprehensive range of amenities that cater to the most discerning urban dwellers.";
    
    $highlights = [
      'Premium residential development with luxury finishes',
      'Prime location with excellent connectivity',
      'Modern amenities and world-class facilities',
      'Thoughtfully designed interiors by renowned architects',
      'Sophisticated architectural design with panoramic views'
    ];
    
    $gallery = [
      'images/projects/Front View.jpg',
      'images/projects/Perspective 02.jpg',
      'images/projects/Rear View.jpg',
      'images/projects/Perspective 01.jpg',
      'images/projects/Deck View.jpg',
      // Luxury bedroom images
      'https://images.unsplash.com/photo-1615529328331-f8917597711f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      'https://images.unsplash.com/photo-1615873968403-89e068629265?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      // Luxury bathroom images
      'https://images.unsplash.com/photo-1612320657876-1c3c0a0a8c7a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      // Dining hall images
      'https://images.unsplash.com/photo-1617103996702-96ff29b1c467?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      // Kitchen images
      'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      'https://images.unsplash.com/photo-1556911220-bff31c812dba?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      // Additional luxury interiors
      'https://images.unsplash.com/photo-1615529328331-f8917597711f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
      'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80',
    ];
    
    $features = [
      'Spacious living areas with premium marble flooring',
      'Modern Italian kitchen with high-end appliances',
      'Luxurious bathrooms with imported marble and gold fittings',
      'Custom-designed walk-in closets and storage solutions',
      'Private balconies with panoramic city views',
      'Smart home automation system',
      '24/7 security with concierge services',
      'Infinity swimming pool and spa facilities',
      'Landscaped gardens and meditation areas',
      'Underground valet parking facilities',
      'Private cinema and entertainment lounge',
      'Wellness center with gym and yoga studio',
      'Temperature-controlled wine cellar',
      'Direct elevator access to each residence'
    ];
    
    $specifications = [
      'Project Type: Luxury Residential Suites',
      'Unit Types: 2, 3 & 4 Bedroom Apartments',
      'Total Area: 25,000 sq.ft.',
      'Floors: G+4 Premium Residences',
      'Status: Completed',
      'Handover: Q4 2023'
    ];
    
    $locationBenefits = [
      'Prime location with easy access to major highways',
      'Proximity to luxury shopping malls and boutiques',
      'Close to international schools and healthcare facilities',
      'Access to premium public transportation',
      'Nearby fine dining and entertainment options',
      'Walking distance to parks and recreational areas'
    ];
    
    $residentialSpaces = [
      'Master bedrooms with en-suite bathrooms',
      'Guest bedrooms with private balconies',
      'Formal living and dining areas',
      'Gourmet kitchen with breakfast nook',
      'Family entertainment lounge',
      'Home office/study room'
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
            <div class="absolute top-1/4 left-10 w-4 h-4 bg-luxury-gold rounded-full animate-float opacity-30"></div>
            <div class="absolute bottom-1/3 right-20 w-6 h-6 bg-luxury-gold/20 rounded-full animate-float animation-delay-1000 opacity-20"></div>
            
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
                                <i class="fas fa-crown mr-2"></i>{{ $title }}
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
                        <div class="glass-effect rounded-2xl p-6 min-w-[200px] hover-lift gold-glow">
                            <div class="text-platinum text-sm font-semibold uppercase tracking-wider mb-2">
                                <i class="fas fa-home mr-2"></i>Project Type
                            </div>
                            <div class="text-4xl font-bold text-white">Luxury <span class="text-lg">Residences</span></div>
                        </div>
                        <div class="glass-effect rounded-2xl p-6 min-w-[200px] hover-lift gold-glow">
                            <div class="text-platinum text-sm font-semibold uppercase tracking-wider mb-2">
                                <i class="fas fa-door-open mr-2"></i>Unit Types
                            </div>
                            <div class="text-4xl font-bold text-white">2-4 <span class="text-lg">Bedrooms</span></div>
                        </div>
                        <div class="glass-effect rounded-2xl p-6 min-w-[200px] hover-lift gold-glow">
                            <div class="text-platinum text-sm font-semibold uppercase tracking-wider mb-2">
                                <i class="fas fa-check-circle mr-2"></i>Status
                            </div>
                            <div class="text-4xl font-bold text-white">Completed</div>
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
                    <div class="w-24 h-1 bg-gradient-to-r from-luxury-gold to-transparent mr-6"></div>
                    <h2 class="text-5xl font-bold text-white">
                        <span class="gradient-text">Unparalleled</span> Luxury
                    </h2>
                </div>
                
                <div class="glass-effect rounded-3xl p-10 mb-16 platinum-border">
                    <p class="text-xl text-gray-300 leading-relaxed mb-8">
                        {{ $description }}
                    </p>
                    
                    <!-- Highlight Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mt-12">
                        <div class="text-center p-6">
                            <div class="text-5xl font-bold text-luxury-gold mb-2">25K</div>
                            <div class="text-gray-400 uppercase text-sm tracking-wider">Square Feet</div>
                        </div>
                        <div class="text-center p-6">
                            <div class="text-5xl font-bold text-luxury-gold mb-2">5</div>
                            <div class="text-gray-400 uppercase text-sm tracking-wider">Premium Floors</div>
                        </div>
                        <div class="text-center p-6">
                            <div class="text-5xl font-bold text-luxury-gold mb-2">40+</div>
                            <div class="text-gray-400 uppercase text-sm tracking-wider">Luxury Units</div>
                        </div>
                        <div class="text-center p-6">
                            <div class="text-5xl font-bold text-luxury-gold mb-2">100%</div>
                            <div class="text-gray-400 uppercase text-sm tracking-wider">Premium Finishes</div>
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

                <!-- Category Navigation -->
                <div class="flex flex-wrap justify-center gap-4 mb-12">
                    <button class="px-6 py-3 glass-effect rounded-full hover:bg-luxury-gold hover:text-dark transition-all" onclick="filterGallery('all')">
                        <i class="fas fa-th mr-2"></i> All Views
                    </button>
                    <button class="px-6 py-3 glass-effect rounded-full hover:bg-luxury-gold hover:text-dark transition-all" onclick="filterGallery('bedroom')">
                        <i class="fas fa-bed mr-2"></i> Bedrooms
                    </button>
                    <button class="px-6 py-3 glass-effect rounded-full hover:bg-luxury-gold hover:text-dark transition-all" onclick="filterGallery('bathroom')">
                        <i class="fas fa-bath mr-2"></i> Bathrooms
                    </button>
                    <button class="px-6 py-3 glass-effect rounded-full hover:bg-luxury-gold hover:text-dark transition-all" onclick="filterGallery('kitchen')">
                        <i class="fas fa-utensils mr-2"></i> Kitchen
                    </button>
                    <button class="px-6 py-3 glass-effect rounded-full hover:bg-luxury-gold hover:text-dark transition-all" onclick="filterGallery('dining')">
                        <i class="fas fa-dining-room mr-2"></i> Dining
                    </button>
                </div>

                <!-- Large Main Gallery -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                    @if(isset($gallery[0]))
                    <div class="relative overflow-hidden rounded-3xl hover-lift group">
                        <div class="aspect-[16/10] overflow-hidden">
                            <img src="{{ $gallery[0] }}" 
                                 alt="Pearlshire Front View"
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000">
                        </div>
                        <div class="absolute inset-0 image-overlay flex items-end p-10">
                            <div>
                                <div class="text-luxury-gold text-sm font-semibold uppercase tracking-wider mb-2">Architectural Marvel</div>
                                <h3 class="text-3xl font-bold text-white">Grand Entrance</h3>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @if(isset($gallery[5]))
                    <div class="relative overflow-hidden rounded-3xl hover-lift group">
                        <div class="aspect-[16/10] overflow-hidden">
                            <img src="{{ $gallery[5] }}" 
                                 alt="Luxury Master Bedroom"
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000">
                        </div>
                        <div class="absolute inset-0 image-overlay flex items-end p-10">
                            <div>
                                <div class="text-luxury-gold text-sm font-semibold uppercase tracking-wider mb-2">Master Suite</div>
                                <h3 class="text-3xl font-bold text-white">Luxury Bedroom</h3>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Auto-Sliding Carousel -->
                <div class="mb-12">
                    <div class="relative overflow-hidden rounded-3xl glass-effect">
                        <div class="flex overflow-x-auto elegant-scrollbar pb-4" id="carousel">
                            @foreach(array_slice($gallery, 1, 8) as $index => $image)
                            <div class="carousel-slide flex-shrink-0 w-80 mx-2">
                                <div class="aspect-video overflow-hidden rounded-2xl">
                                    <img src="{{ $image }}" 
                                         alt="Pearlshire Gallery {{ $index + 1 }}"
                                         class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                                </div>
                                <div class="p-4 text-center">
                                    @if($index < 3)
                                    <div class="text-sm font-semibold text-luxury-gold mb-1">Architectural View {{ $index + 1 }}</div>
                                    @elseif($index < 6)
                                    <div class="text-sm font-semibold text-luxury-gold mb-1">Interior View {{ $index + 1 }}</div>
                                    @else
                                    <div class="text-sm font-semibold text-luxury-gold mb-1">Luxury View {{ $index + 1 }}</div>
                                    @endif
                                    <div class="text-xs text-gray-400">Pearlshire Bond Enclave</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="absolute top-1/2 left-4 transform -translate-y-1/2">
                            <button onclick="scrollCarousel(-1)" class="w-12 h-12 rounded-full bg-black/50 hover:bg-luxury-gold/80 transition-colors flex items-center justify-center text-luxury-gold">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                        </div>
                        <div class="absolute top-1/2 right-4 transform -translate-y-1/2">
                            <button onclick="scrollCarousel(1)" class="w-12 h-12 rounded-full bg-black/50 hover:bg-luxury-gold/80 transition-colors flex items-center justify-center text-luxury-gold">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Grid Gallery -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" id="galleryGrid">
                    @foreach(array_slice($gallery, 9) as $index => $image)
                    <div class="relative overflow-hidden rounded-2xl hover-lift group cursor-pointer gallery-item" 
                         data-category="@if($index < 4) bedroom @elseif($index < 7) bathroom @elseif($index < 9) dining @else kitchen @endif">
                        <div class="aspect-square overflow-hidden">
                            <img src="{{ $image }}" 
                                 alt="Pearlshire Gallery {{ $index + 10 }}"
                                 class="w-full h-full object-cover transform group-hover:scale-125 transition-transform duration-700">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <div class="text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                @if($index < 4)
                                <div class="text-xs font-semibold text-luxury-gold mb-1">Luxury Bedroom {{ $index + 1 }}</div>
                                @elseif($index < 7)
                                <div class="text-xs font-semibold text-luxury-gold mb-1">Spa Bathroom {{ $index - 3 }}</div>
                                @elseif($index < 9)
                                <div class="text-xs font-semibold text-luxury-gold mb-1">Dining Area {{ $index - 6 }}</div>
                                @else
                                <div class="text-xs font-semibold text-luxury-gold mb-1">Gourmet Kitchen {{ $index - 8 }}</div>
                                @endif
                                <div class="font-medium">Pearlshire Bond Enclave</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Gallery Stats -->
                <div class="mt-12 glass-effect rounded-2xl p-8 platinum-border">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-2xl font-bold text-white mb-2">Luxury Gallery Collection</h4>
                            <p class="text-gray-400">{{ count($gallery) }} High-resolution Images & Renderings</p>
                        </div>
                        <button class="px-6 py-3 bg-luxury-gold text-dark font-bold rounded-lg hover:bg-platinum transition-all hover-lift" onclick="openLightbox(0)">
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
                                @foreach($features as $index => $feature)
                                <div class="glass-effect rounded-2xl p-8 hover-lift gold-glow">
                                    <div class="flex items-start">
                                        <div class="w-12 h-12 bg-luxury-gold/10 rounded-xl flex items-center justify-center mr-4">
                                            @if(stripos($feature, 'kitchen') !== false)
                                            <i class="fas fa-utensils text-luxury-gold text-lg"></i>
                                            @elseif(stripos($feature, 'bathroom') !== false)
                                            <i class="fas fa-bath text-luxury-gold text-lg"></i>
                                            @elseif(stripos($feature, 'bedroom') !== false || stripos($feature, 'closet') !== false)
                                            <i class="fas fa-bed text-luxury-gold text-lg"></i>
                                            @elseif(stripos($feature, 'pool') !== false || stripos($feature, 'spa') !== false)
                                            <i class="fas fa-swimming-pool text-luxury-gold text-lg"></i>
                                            @else
                                            <i class="fas fa-check text-luxury-gold text-lg"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="text-xl font-bold text-white mb-2">{{ $feature }}</h4>
                                            <p class="text-gray-400 text-sm">Premium feature designed for luxurious living</p>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Residential Spaces -->
                        <div class="mb-12">
                            <h2 class="text-5xl font-bold text-white mb-8">
                                <span class="gradient-text">Residential</span> Spaces
                            </h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                @foreach($residentialSpaces as $index => $space)
                                <div class="platinum-border rounded-2xl p-8 hover-lift">
                                    <div class="w-16 h-16 bg-luxury-gold/10 rounded-2xl flex items-center justify-center mb-6">
                                        @if(stripos($space, 'bedroom') !== false)
                                        <i class="fas fa-bed text-luxury-gold text-2xl"></i>
                                        @elseif(stripos($space, 'bathroom') !== false)
                                        <i class="fas fa-bath text-luxury-gold text-2xl"></i>
                                        @elseif(stripos($space, 'kitchen') !== false)
                                        <i class="fas fa-utensils text-luxury-gold text-2xl"></i>
                                        @elseif(stripos($space, 'dining') !== false)
                                        <i class="fas fa-utensils text-luxury-gold text-2xl"></i>
                                        @elseif(stripos($space, 'office') !== false)
                                        <i class="fas fa-laptop text-luxury-gold text-2xl"></i>
                                        @else
                                        <i class="fas fa-couch text-luxury-gold text-2xl"></i>
                                        @endif
                                    </div>
                                    <h3 class="text-2xl font-bold text-white mb-4">{{ $space }}</h3>
                                    <p class="text-gray-400">Designed for comfort, luxury, and optimal living experience</p>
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
                                    <div class="flex items-center mb-6">
                                        <div class="w-12 h-12 bg-gradient-to-r from-luxury-gold to-yellow-600 rounded-xl flex items-center justify-center mr-4">
                                            <span class="text-white font-bold">{{ $index + 1 }}</span>
                                        </div>
                                        <h3 class="text-2xl font-bold text-white">{{ $highlight }}</h3>
                                    </div>
                                    <p class="text-gray-400">A key feature that sets Pearlshire Bond Enclave apart from conventional residential developments.</p>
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
                                    <i class="fas fa-clipboard-list text-luxury-gold mr-3"></i>Specifications
                                </h3>
                                <div class="space-y-6">
                                    @foreach($specifications as $spec)
                                    <div class="pb-4 border-b border-luxury-gold/30 last:border-b-0">
                                        <div class="text-sm text-luxury-gold mb-1">{{ explode(':', $spec)[0] }}</div>
                                        <div class="text-lg font-semibold text-white">{{ trim(explode(':', $spec)[1]) }}</div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Location Benefits -->
                            <div class="glass-effect rounded-3xl p-8 gold-glow">
                                <h3 class="text-2xl font-bold text-white mb-6">
                                    <i class="fas fa-map-marked-alt text-luxury-gold mr-3"></i>Location Benefits
                                </h3>
                                <div class="space-y-4">
                                    @foreach($locationBenefits as $benefit)
                                    <div class="flex items-start">
                                        <i class="fas fa-check-circle text-luxury-gold/70 mt-1 mr-3"></i>
                                        <span class="text-gray-300">{{ $benefit }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Luxury CTA -->
                            <div class="bg-gradient-to-br from-luxury-gold/20 to-transparent rounded-3xl p-8 border border-luxury-gold/30">
                                <div class="w-16 h-16 bg-gradient-to-r from-luxury-gold to-yellow-600 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                                    <i class="fas fa-crown text-white text-2xl"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-white mb-4 text-center">Private Viewing</h3>
                                <p class="text-gray-300 mb-6 text-center">
                                    Experience luxury living firsthand. Book an exclusive private tour of Pearlshire Bond Enclave.
                                </p>
                                <a href="/contact" 
                                   class="w-full inline-flex items-center justify-center px-6 py-4 bg-luxury-gold text-dark font-bold rounded-xl hover:bg-platinum transition-all duration-300 hover-lift shadow-lg">
                                    <i class="fas fa-calendar-alt mr-3"></i>Schedule Private Tour
                                </a>
                            </div>

                            <!-- Construction Timeline -->
                            <div class="glass-effect rounded-3xl p-8">
                                <h4 class="text-xl font-bold text-white mb-4">Project Timeline</h4>
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-400">Planning & Design</span>
                                        <span class="text-luxury-gold font-semibold">Q1 2022</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-400">Construction Start</span>
                                        <span class="text-luxury-gold font-semibold">Q2 2022</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-400">Completion</span>
                                        <span class="text-luxury-gold font-semibold">Q4 2023</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-400">Handover</span>
                                        <span class="text-luxury-gold font-semibold">Q1 2024</span>
                                    </div>
                                </div>
                                <a href="{{ route('projects') }}" 
                                   class="mt-6 inline-flex items-center text-luxury-gold font-semibold hover:text-light-platinum transition-colors group">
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
                        <div class="text-6xl font-bold text-luxury-gold mb-4 text-glow">100%</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Premium Finishes</div>
                    </div>
                    <div class="p-8">
                        <div class="text-6xl font-bold text-luxury-gold mb-4 text-glow">24/7</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Concierge Service</div>
                    </div>
                    <div class="p-8">
                        <div class="text-6xl font-bold text-luxury-gold mb-4 text-glow">15+</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Luxury Amenities</div>
                    </div>
                    <div class="p-8">
                        <div class="text-6xl font-bold text-luxury-gold mb-4 text-glow">3</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Unit Types Available</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Interior Design Section -->
        <section class="container mx-auto px-6 lg:px-8 mb-24">
            <div class="max-w-6xl mx-auto">
                <div class="platinum-border rounded-3xl p-12">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                        <div>
                            <h2 class="text-5xl font-bold text-white mb-6">
                                <span class="gradient-text">Interior</span> Excellence
                            </h2>
                            <p class="text-gray-300 text-lg mb-8">
                                Every interior space at Pearlshire Bond Enclave is crafted with meticulous attention to detail, 
                                featuring premium materials, custom designs, and luxurious finishes that create an ambiance of 
                                sophisticated elegance.
                            </p>
                            <div class="space-y-6">
                                <div class="flex items-center">
                                    <i class="fas fa-palette text-luxury-gold text-2xl mr-4"></i>
                                    <div>
                                        <h4 class="text-xl font-bold text-white">Custom Design</h4>
                                        <p class="text-gray-400">Personalized interior schemes</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-gem text-luxury-gold text-2xl mr-4"></i>
                                    <div>
                                        <h4 class="text-xl font-bold text-white">Premium Materials</h4>
                                        <p class="text-gray-400">Italian marble, fine woods, and luxury fabrics</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-lightbulb text-luxury-gold text-2xl mr-4"></i>
                                    <div>
                                        <h4 class="text-xl font-bold text-white">Smart Lighting</h4>
                                        <p class="text-gray-400">Automated mood lighting systems</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="relative">
                            <img src="{{ $gallery[6] }}" 
                                 alt="Luxury Interior Design"
                                 class="rounded-2xl shadow-2xl">
                            <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-gradient-to-r from-luxury-gold to-yellow-600 rounded-2xl flex items-center justify-center">
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-white">A+</div>
                                    <div class="text-xs text-yellow-200">Design Rating</div>
                                </div>
                            </div>
                        </div>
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
                        <a href="#" class="w-10 h-10 rounded-full bg-slate hover:bg-luxury-gold transition-colors flex items-center justify-center">
                            <i class="fab fa-linkedin-in text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate hover:bg-luxury-gold transition-colors flex items-center justify-center">
                            <i class="fab fa-instagram text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate hover:bg-luxury-gold transition-colors flex items-center justify-center">
                            <i class="fab fa-facebook-f text-white"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold text-white mb-6">Luxury Projects</h4>
                    <ul class="space-y-3">
                        <li><a href="/projects/pearlshire" class="text-luxury-gold hover:text-yellow-300 transition-colors">Pearlshire Bond Enclave</a></li>
                        <li><a href="{{ route('projects') }}" class="text-gray-400 hover:text-platinum transition-colors">All Projects</a></li>
                        <li><a href="/services" class="text-gray-400 hover:text-platinum transition-colors">Residential Services</a></li>
                        <li><a href="/about" class="text-gray-400 hover:text-platinum transition-colors">About Globecon</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold text-white mb-6">Contact Info</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt text-luxury-gold mr-3"></i>
                            Prime Luxury Locations
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone text-luxury-gold mr-3"></i>
                            +971 4 123 4567
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-luxury-gold mr-3"></i>
                            info@globecon.com
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold text-white mb-6">Exclusive Updates</h4>
                    <p class="text-gray-400 mb-4">Subscribe for premium project updates</p>
                    <div class="flex">
                        <input type="email" placeholder="Your email" 
                               class="bg-slate text-white px-4 py-3 rounded-l-lg flex-grow focus:outline-none focus:ring-2 focus:ring-luxury-gold">
                        <button class="bg-luxury-gold text-dark px-4 rounded-r-lg hover:bg-platinum transition-colors">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="pt-8 border-t border-slate text-center text-gray-500">
                <p>© {{ date('Y') }} Globecon Construction. All rights reserved. | Pearlshire - Bond Enclave Luxury Residences</p>
            </div>
        </div>
    </footer>

    <!-- Lightbox Modal -->
    <div id="lightboxModal" class="fixed inset-0 bg-black/95 z-50 hidden items-center justify-center p-4">
        <div class="relative max-w-6xl max-h-[90vh]">
            <img id="lightboxImage" class="max-h-[80vh] object-contain rounded-lg">
            <button onclick="closeLightbox()" class="absolute top-4 right-4 text-2xl text-white hover:text-luxury-gold">
                <i class="fas fa-times"></i>
            </button>
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-4">
                <button onclick="prevImage()" class="w-10 h-10 rounded-full bg-black/50 hover:bg-luxury-gold/80 flex items-center justify-center text-white">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button onclick="nextImage()" class="w-10 h-10 rounded-full bg-black/50 hover:bg-luxury-gold/80 flex items-center justify-center text-white">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            <div class="absolute bottom-4 right-4 text-white bg-black/50 px-3 py-1 rounded-lg">
                <span id="imageCounter"></span>
            </div>
        </div>
    </div>

    <!-- Back to Top -->
    <button id="backToTop" class="fixed bottom-8 right-8 w-12 h-12 bg-luxury-gold text-dark rounded-full shadow-lg hover:bg-platinum transition-all hover-lift hidden">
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
            image.src = galleryImages[currentImageIndex];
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
        
        function filterGallery(category) {
            const items = document.querySelectorAll('.gallery-item');
            items.forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Update active button
            document.querySelectorAll('button').forEach(btn => {
                btn.classList.remove('bg-luxury-gold', 'text-dark');
            });
            event.target.classList.add('bg-luxury-gold', 'text-dark');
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
            document.querySelectorAll('.gallery-item').forEach((item, index) => {
                item.addEventListener('click', () => {
                    openLightbox(index + 9); // Offset for first 9 images
                });
            });
            
            // Click on carousel images to open lightbox
            document.querySelectorAll('#carousel img').forEach((item, index) => {
                item.addEventListener('click', () => {
                    openLightbox(index + 1); // Offset for first main image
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
            
            // Add hover effect to all interactive elements
            document.querySelectorAll('a, button').forEach(element => {
                element.addEventListener('mouseenter', () => {
                    element.style.transform = 'translateY(-2px)';
                });
                element.addEventListener('mouseleave', () => {
                    element.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>