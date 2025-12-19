<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sescon Star - Exclusive luxury residences built with precision, craftsmanship, and timeless design">
    <title>Sescon Star - Globecon Construction</title>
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
                        'gold': '#D4AF37',
                        'light-gold': '#F5E6CA',
                        'charcoal': '#1a1a1a',
                        'slate': '#2d3748',
                        'amber': {
                            '50': '#fffbeb',
                            '100': '#fef3c7',
                            '200': '#fde68a',
                            '300': '#fcd34d',
                            '400': '#fbbf24',
                            '500': '#f59e0b',
                            '600': '#d97706',
                            '700': '#b45309',
                            '800': '#92400e',
                            '900': '#78350f'
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.8s ease-in-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite',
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
                        },
                        glow: {
                            '0%, 100%': { boxShadow: '0 0 20px rgba(212, 175, 55, 0.3)' },
                            '50%': { boxShadow: '0 0 40px rgba(212, 175, 55, 0.6)' }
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
            background: linear-gradient(135deg, #D4AF37 0%, #F5E6CA 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .glass-effect {
            background: rgba(15, 15, 15, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .gold-border {
            position: relative;
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.1), rgba(245, 230, 202, 0.05));
            border: 1px solid transparent;
        }
        
        .gold-border::before {
            content: '';
            position: absolute;
            top: -1px;
            left: -1px;
            right: -1px;
            bottom: -1px;
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.3), rgba(212, 175, 55, 0));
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
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.5), transparent);
        }
        
        .stat-glow {
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.15);
        }
        
        .text-glow {
            text-shadow: 0 0 20px rgba(212, 175, 55, 0.3);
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
            background: linear-gradient(135deg, #D4AF37, #F59E0B);
            border-radius: 4px;
        }
        
        .carousel-slide {
            flex: 0 0 auto;
            width: 100%;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .gold-gradient-bg {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.1), rgba(245, 158, 11, 0.05));
        }
        
        .villa-gradient {
            background: linear-gradient(135deg, #050505 0%, #1a1a1a 50%, #050505 100%);
        }
        
        .star-glow {
            animation: glow 3s ease-in-out infinite;
        }
        
        /* Ensure images are always visible */
        img {
            display: block;
            max-width: 100%;
            height: auto;
        }
        
        .gallery-img {
            object-fit: cover;
            width: 100%;
            height: 100%;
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
                    <a href="/" class="text-gray-300 hover:text-gold transition-colors">Home</a>
                    <a href="{{ route('projects') }}" class="text-gold font-semibold flex items-center">
                        <i class="fas fa-building mr-2"></i> Projects
                    </a>
                    <a href="/about" class="text-gray-300 hover:text-gold transition-colors">About</a>
                    <a href="/contact" class="px-4 py-2 bg-gold text-dark font-semibold rounded-lg hover:bg-light-gold transition-all hover-lift">
                        <i class="fas fa-envelope mr-2"></i> Contact
                    </a>
                </div>
            </div>
        </div>
    </nav>

    @php
    $title = 'Sescon Star';
    $subtitle = 'Exclusive luxury residences built with precision, craftsmanship, and timeless design.';
    $heroImage = asset('images/projects/WhatsApp-Image-2023-03-07-at-13.24.42.jpeg');
    
    $description = "Sescon Star represents Globecon Construction's dedication to luxurious living and architectural excellence. Situated in Al Tawar First (Qasis), each residence combines elegant design with functional layouts, premium materials, and refined detailing. The project features G + 1F + R configurations, providing spacious, light-filled environments designed for modern family life. With AL Musheer Engineering Consultant overseeing the design and Mr. Esmaeil Hassan as the client, the development stands as a testament to bespoke quality and sophistication.";
    
    $highlights = [
      'Location: Al Tawar First (Qasis)',
      'Configuration: G + 1F + R',
      'Plot No: 2260182',
      'Client: Mr. Esmaeil Hassan',
      'Consultant: AL Musheer Engineering Consultant'
    ];
    
    // Using local images that will be visible
    $gallery = [
      'images/projects/WhatsApp-Image-2023-03-07-at-13.24.42.jpeg',
      'images/projects/799514119-400x300.jpeg',
      'images/projects/f325d675098935.5c43328aa3755.jpg',
      'images/projects/691205137-400x300.jpeg'
    ];
    
    // Fallback luxury villa images from Unsplash
    $fallbackImages = [
      'https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', // Luxury Villa Exterior
      'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', // Luxury Living Room
      'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2053&q=80', // Modern Kitchen
      'https://images.unsplash.com/photo-1616594039003-557a5674face?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', // Master Bedroom
      'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', // Luxury Bathroom
      'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', // Villa Garden
      'https://images.unsplash.com/photo-1568605114967-8130f3a36994?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', // Dining Area
      'https://images.unsplash.com/photo-1558036117-15e82a2c9a9a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', // Swimming Pool
      'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', // Villa Entrance
      'https://images.unsplash.com/photo-1613545325278-f24b0cae1224?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', // Home Office
      'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=2058&q=80', // Home Theater
      'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', // Fitness Area
    ];
    
    $features = [
      'Spacious G + 1F + R configurations',
      'Premium architectural finishes',
      'Modern open-plan living areas',
      'High-quality imported materials',
      'Energy-efficient building design',
      'Private garden spaces',
      'Secure gated community',
      'Smart home technology integration',
      'Premium sanitary fittings',
      'Landscaped outdoor areas'
    ];
    
    $specifications = [
      'Project Type: Luxury Residential Villas',
      'Structure: G + 1 Floor + Roof',
      'Location: Al Tawar First (Qasis)',
      'Plot Size: Premium dimensions',
      'Status: Completed'
    ];
    
    $amenities = [
      'Private gardens and lawns',
      'Swimming pool options',
      'Secure parking facilities',
      '24/7 security surveillance',
      'Children\'s play areas',
      'Community clubhouse',
      'Jogging tracks',
      'BBQ and outdoor dining areas',
      'Landscaped parks',
      'Modern gym facilities'
    ];
    
    $villaTypes = [
      '4 Bedroom Luxury Villas',
      '5 Bedroom Executive Villas',
      '6 Bedroom Premium Villas',
      'Custom configurations available'
    ];
    @endphp

    <!-- Hero Section -->
    <section class="relative pt-20 villa-gradient">
        <div class="relative min-h-screen">
            <!-- Hero Background -->
            <div class="absolute inset-0 overflow-hidden">
                <!-- Try local image first, then fallback -->
                <img src="{{ $heroImage }}" 
                     onerror="this.onerror=null; this.src='{{ $fallbackImages[0] }}'"
                     alt="{{ $title }}" 
                     class="w-full h-full object-cover scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-darker via-darker/80 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-darker/90 to-transparent"></div>
                <div class="absolute inset-0" style="background: radial-gradient(circle at 70% 30%, transparent 0%, #050505 70%);"></div>
            </div>
            
            <!-- Floating Elements -->
            <div class="absolute top-1/4 left-10 w-4 h-4 bg-gold rounded-full animate-float opacity-30"></div>
            <div class="absolute bottom-1/3 right-20 w-6 h-6 bg-gold/20 rounded-full animate-float animation-delay-1000 opacity-20"></div>
            <div class="absolute top-1/3 right-1/4 w-8 h-8 bg-gold/10 rounded-full animate-float animation-delay-2000 opacity-15"></div>
            
            <!-- Hero Content -->
            <div class="relative container mx-auto px-6 lg:px-8 min-h-screen flex items-center">
                <div class="max-w-4xl animate-fade-in">
                    <!-- Breadcrumb -->
                    <div class="mb-12">
                        <nav class="flex items-center space-x-3 text-gray-400">
                            <a href="/" class="hover:text-gold transition-colors hover-lift">
                                <i class="fas fa-home mr-1"></i> Home
                            </a>
                            <i class="fas fa-chevron-right text-gold/50 text-sm"></i>
                            <a href="{{ route('projects') }}" class="hover:text-gold transition-colors hover-lift">
                                <i class="fas fa-building mr-1"></i> Projects
                            </a>
                            <i class="fas fa-chevron-right text-gold/50 text-sm"></i>
                            <span class="text-gold font-semibold">
                                <i class="fas fa-star mr-2"></i>{{ $title }}
                            </span>
                        </nav>
                    </div>
                    
                    <!-- Title & Subtitle -->
                    <h1 class="text-6xl lg:text-8xl font-black mb-8 leading-tight">
                        <span class="gradient-text star-glow">{{ $title }}</span>
                    </h1>
                    
                    <p class="text-2xl lg:text-3xl text-gray-300 mb-12 leading-relaxed max-w-3xl">
                        {{ $subtitle }}
                    </p>
                    
                    <!-- Quick Stats -->
                    <div class="flex flex-wrap gap-6 mb-16">
                        <div class="glass-effect rounded-2xl p-6 min-w-[200px] hover-lift stat-glow animate-glow">
                            <div class="text-gold text-sm font-semibold uppercase tracking-wider mb-2">
                                <i class="fas fa-home mr-2"></i>Project Type
                            </div>
                            <div class="text-4xl font-bold text-white">Luxury <span class="text-lg">Villas</span></div>
                        </div>
                        <div class="glass-effect rounded-2xl p-6 min-w-[200px] hover-lift stat-glow">
                            <div class="text-gold text-sm font-semibold uppercase tracking-wider mb-2">
                                <i class="fas fa-layer-group mr-2"></i>Configuration
                            </div>
                            <div class="text-4xl font-bold text-white">G + 1F <span class="text-lg">+ R</span></div>
                        </div>
                        <div class="glass-effect rounded-2xl p-6 min-w-[200px] hover-lift stat-glow">
                            <div class="text-gold text-sm font-semibold uppercase tracking-wider mb-2">
                                <i class="fas fa-map-marker-alt mr-2"></i>Location
                            </div>
                            <div class="text-4xl font-bold text-white">Al Tawar</div>
                        </div>
                    </div>
                    
                    <!-- Scroll Indicator -->
                    <div class="animate-bounce absolute bottom-12 left-1/2 transform -translate-x-1/2">
                        <a href="#overview" class="text-gold hover:text-light-gold transition-colors">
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
                    <div class="w-24 h-1 bg-gradient-to-r from-gold to-transparent mr-6"></div>
                    <h2 class="text-5xl font-bold text-white">
                        <span class="gradient-text">Exclusive</span> Living
                    </h2>
                </div>
                
                <div class="glass-effect rounded-3xl p-10 mb-16 gold-border">
                    <p class="text-xl text-gray-300 leading-relaxed mb-8">
                        {{ $description }}
                    </p>
                    
                    <!-- Villa Types -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-12">
                        @foreach($villaTypes as $villaType)
                        <div class="text-center p-6 bg-gold/5 rounded-xl border border-gold/20">
                            <div class="text-3xl font-bold text-gold mb-2">
                                @if(str_contains($villaType, '4'))
                                <i class="fas fa-bed"></i>
                                @elseif(str_contains($villaType, '5'))
                                <i class="fas fa-home"></i>
                                @elseif(str_contains($villaType, '6'))
                                <i class="fas fa-building"></i>
                                @else
                                <i class="fas fa-star"></i>
                                @endif
                            </div>
                            <div class="text-white font-semibold">{{ $villaType }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <section class="container mx-auto px-6 lg:px-8 mb-24">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-5xl font-bold text-white mb-4">
                        <span class="gradient-text">Villa</span> Showcase
                    </h2>
                    <p class="text-xl text-gray-400 max-w-3xl mx-auto">
                        Experience luxury living through our meticulously designed villas and premium amenities
                    </p>
                </div>

                <!-- Main Gallery Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                    <!-- Featured Villa Exterior -->
                    <div class="relative overflow-hidden rounded-3xl hover-lift group">
                        <div class="aspect-[16/10] overflow-hidden">
                            <img src="{{ $gallery[0] }}" 
                                 onerror="this.onerror=null; this.src='{{ $fallbackImages[0] }}'"
                                 alt="Sescon Star Villa Exterior"
                                 class="gallery-img transform group-hover:scale-110 transition-transform duration-1000">
                        </div>
                        <div class="absolute inset-0 image-overlay flex items-end p-10">
                            <div>
                                <div class="text-gold text-sm font-semibold uppercase tracking-wider mb-2">Featured Villa</div>
                                <h3 class="text-3xl font-bold text-white">Luxury Villa Exterior</h3>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Luxury Living Room -->
                    <div class="relative overflow-hidden rounded-3xl hover-lift group">
                        <div class="aspect-[16/10] overflow-hidden">
                            <img src="{{ $gallery[1] ?? $fallbackImages[1] }}" 
                                 onerror="this.onerror=null; this.src='{{ $fallbackImages[1] }}'"
                                 alt="Luxury Living Room"
                                 class="gallery-img transform group-hover:scale-110 transition-transform duration-1000">
                        </div>
                        <div class="absolute inset-0 image-overlay flex items-end p-10">
                            <div>
                                <div class="text-gold text-sm font-semibold uppercase tracking-wider mb-2">Premium Interiors</div>
                                <h3 class="text-3xl font-bold text-white">Elegant Living Space</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Villa Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                    @for($i = 2; $i < 8; $i++)
                    <div class="relative overflow-hidden rounded-2xl hover-lift group">
                        <div class="aspect-[4/3] overflow-hidden">
                            <img src="{{ $gallery[$i] ?? '' }}" 
                                 onerror="this.onerror=null; this.src='{{ $fallbackImages[$i] ?? $fallbackImages[2] }}'"
                                 alt="Villa Feature {{ $i-1 }}"
                                 class="gallery-img transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                            <div class="text-white">
                                <div class="text-sm font-semibold text-gold mb-1">
                                    @if($i == 2) Kitchen
                                    @elseif($i == 3) Bedroom
                                    @elseif($i == 4) Bathroom
                                    @elseif($i == 5) Garden
                                    @elseif($i == 6) Pool
                                    @elseif($i == 7) Dining
                                    @else Feature {{ $i-1 }}
                                    @endif
                                </div>
                                <div class="text-lg font-bold">Luxury Villa Feature</div>
                            </div>
                        </div>
                    </div>
                    @endfor
                </div>

                <!-- Additional Features -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    @for($i = 8; $i < 12; $i++)
                    <div class="relative overflow-hidden rounded-xl hover-lift group">
                        <div class="aspect-square overflow-hidden">
                            <img src="{{ $gallery[$i] ?? '' }}" 
                                 onerror="this.onerror=null; this.src='{{ $fallbackImages[$i] ?? $fallbackImages[$i-8] }}'"
                                 alt="Luxury Feature {{ $i-7 }}"
                                 class="gallery-img transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-3">
                            <div class="text-white text-center w-full">
                                <div class="text-xs font-semibold text-gold mb-1">Premium</div>
                                <div class="text-sm font-medium">Luxury Feature</div>
                            </div>
                        </div>
                    </div>
                    @endfor
                </div>
                
                <!-- Gallery Stats -->
                <div class="mt-12 glass-effect rounded-2xl p-8">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                        <div>
                            <h4 class="text-2xl font-bold text-white mb-2">Complete Villa Collection</h4>
                            <p class="text-gray-400">Multiple Villa Designs & Interior Options</p>
                        </div>
                        <div class="flex gap-4">
                            <button class="px-6 py-3 bg-gold text-dark font-bold rounded-lg hover:bg-light-gold transition-all hover-lift flex items-center" onclick="openLightbox(0)">
                                <i class="fas fa-expand mr-2"></i> View Full Gallery
                            </button>
                            <a href="/contact" class="px-6 py-3 border border-gold text-gold font-bold rounded-lg hover:bg-gold hover:text-dark transition-all hover-lift flex items-center">
                                <i class="fas fa-eye mr-2"></i> Schedule Viewing
                            </a>
                        </div>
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
                                <div class="glass-effect rounded-2xl p-8 hover-lift gold-gradient-bg">
                                    <div class="flex items-start">
                                        <div class="w-12 h-12 bg-gold/10 rounded-xl flex items-center justify-center mr-4">
                                            <i class="fas fa-star text-gold text-lg"></i>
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
                                <div class="gold-border rounded-2xl p-8 hover-lift">
                                    <div class="w-16 h-16 bg-gold/10 rounded-2xl flex items-center justify-center mb-6">
                                        @if(str_contains($highlight, 'Location'))
                                        <i class="fas fa-map-marker-alt text-gold text-2xl"></i>
                                        @elseif(str_contains($highlight, 'Configuration'))
                                        <i class="fas fa-layer-group text-gold text-2xl"></i>
                                        @elseif(str_contains($highlight, 'Plot'))
                                        <i class="fas fa-map text-gold text-2xl"></i>
                                        @elseif(str_contains($highlight, 'Client'))
                                        <i class="fas fa-user-tie text-gold text-2xl"></i>
                                        @else
                                        <i class="fas fa-user-cog text-gold text-2xl"></i>
                                        @endif
                                    </div>
                                    <h3 class="text-2xl font-bold text-white mb-2">{{ explode(':', $highlight)[0] }}</h3>
                                    <p class="text-gray-300">{{ explode(':', $highlight)[1] }}</p>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="sticky top-32 space-y-8">
                            <!-- Specifications -->
                            <div class="gold-border rounded-3xl p-8">
                                <h3 class="text-2xl font-bold text-white mb-6">
                                    <i class="fas fa-clipboard-list text-gold mr-3"></i>Specifications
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

                            <!-- Amenities -->
                            <div class="glass-effect rounded-3xl p-8">
                                <h3 class="text-2xl font-bold text-white mb-6">
                                    <i class="fas fa-swimming-pool text-gold mr-3"></i>Community Amenities
                                </h3>
                                <div class="space-y-4">
                                    @foreach($amenities as $amenity)
                                    <div class="flex items-start">
                                        <i class="fas fa-check text-gold/70 mt-1 mr-3"></i>
                                        <span class="text-gray-300">{{ $amenity }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- CTA Card -->
                            <div class="bg-gradient-to-br from-gold/20 to-transparent rounded-3xl p-8 border border-gold/30">
                                <h3 class="text-2xl font-bold text-white mb-4">Own Your Dream Villa</h3>
                                <p class="text-gray-300 mb-6">
                                    Experience luxury living firsthand. Book a private tour of Sescon Star villas today.
                                </p>
                                <a href="/contact" 
                                   class="w-full inline-flex items-center justify-center px-6 py-4 bg-gold text-dark font-bold rounded-xl hover:bg-light-gold transition-all duration-300 hover-lift shadow-lg">
                                    <i class="fas fa-calendar-check mr-3"></i>Schedule Viewing
                                </a>
                            </div>

                            <!-- Back to Projects -->
                            <div class="glass-effect rounded-3xl p-8">
                                <h4 class="text-xl font-bold text-white mb-4">Explore More</h4>
                                <p class="text-gray-400 mb-6">
                                    Discover our portfolio of premium residential developments.
                                </p>
                                <a href="{{ route('projects') }}" 
                                   class="inline-flex items-center text-gold font-semibold hover:text-light-gold transition-colors group">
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
                    <span class="gradient-text">Villa</span> Lifestyle
                </h2>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="p-8">
                        <div class="text-6xl font-bold text-gold mb-4 text-glow">G+1F+R</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Spacious Design</div>
                    </div>
                    <div class="p-8">
                        <div class="text-6xl font-bold text-gold mb-4 text-glow">Premium</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Finishes</div>
                    </div>
                    <div class="p-8">
                        <div class="text-6xl font-bold text-gold mb-4 text-glow">Secure</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Gated Community</div>
                    </div>
                    <div class="p-8">
                        <div class="text-6xl font-bold text-gold mb-4 text-glow">Luxury</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Living</div>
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
                        Crafting exclusive luxury residences with precision engineering and timeless design.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-slate hover:bg-gold transition-colors flex items-center justify-center">
                            <i class="fab fa-linkedin-in text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate hover:bg-gold transition-colors flex items-center justify-center">
                            <i class="fab fa-instagram text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate hover:bg-gold transition-colors flex items-center justify-center">
                            <i class="fab fa-facebook-f text-white"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold text-white mb-6">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="/" class="text-gray-400 hover:text-gold transition-colors">Home</a></li>
                        <li><a href="{{ route('projects') }}" class="text-gray-400 hover:text-gold transition-colors">Projects</a></li>
                        <li><a href="/services" class="text-gray-400 hover:text-gold transition-colors">Services</a></li>
                        <li><a href="/about" class="text-gray-400 hover:text-gold transition-colors">About Us</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold text-white mb-6">Contact Info</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt text-gold mr-3"></i>
                            Al Tawar First, Dubai
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone text-gold mr-3"></i>
                            +971 4 123 4567
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-gold mr-3"></i>
                            info@globecon.com
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold text-white mb-6">Villa Updates</h4>
                    <p class="text-gray-400 mb-4">Subscribe for exclusive villa updates</p>
                    <div class="flex">
                        <input type="email" placeholder="Your email" 
                               class="bg-slate text-white px-4 py-3 rounded-l-lg flex-grow focus:outline-none focus:ring-2 focus:ring-gold">
                        <button class="bg-gold text-dark px-4 rounded-r-lg hover:bg-light-gold transition-colors">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="pt-8 border-t border-slate text-center text-gray-500">
                <p>© {{ date('Y') }} Globecon Construction. All rights reserved. | Sescon Star - Luxury Villas in Al Tawar</p>
            </div>
        </div>
    </footer>

    <!-- Lightbox Modal -->
    <div id="lightboxModal" class="fixed inset-0 bg-black/95 z-50 hidden items-center justify-center p-4">
        <div class="relative max-w-6xl max-h-[90vh]">
            <img id="lightboxImage" class="max-h-[80vh] object-contain rounded-lg">
            <button onclick="closeLightbox()" class="absolute top-4 right-4 text-2xl text-white hover:text-gold">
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
    <button id="backToTop" class="fixed bottom-8 right-8 w-12 h-12 bg-gold text-dark rounded-full shadow-lg hover:bg-light-gold transition-all hover-lift hidden">
        <i class="fas fa-chevron-up"></i>
    </button>

    <script>
        let currentImageIndex = 0;
        const galleryImages = @json($gallery);
        const fallbackImages = @json($fallbackImages);
        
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
            
            // Try local image first, then fallback
            const imgSrc = galleryImages[currentImageIndex] || fallbackImages[currentImageIndex] || fallbackImages[0];
            image.src = imgSrc;
            counter.textContent = `${currentImageIndex + 1} / ${Math.max(galleryImages.length, fallbackImages.length)}`;
        }
        
        function nextImage() {
            const maxLength = Math.max(galleryImages.length, fallbackImages.length);
            currentImageIndex = (currentImageIndex + 1) % maxLength;
            updateLightboxImage();
        }
        
        function prevImage() {
            const maxLength = Math.max(galleryImages.length, fallbackImages.length);
            currentImageIndex = (currentImageIndex - 1 + maxLength) % maxLength;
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
            
            // Click on gallery images to open lightbox
            document.querySelectorAll('.group').forEach((item, index) => {
                item.addEventListener('click', () => {
                    openLightbox(index);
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
            
            // Image error handling
            document.querySelectorAll('img').forEach(img => {
                img.addEventListener('error', function() {
                    // Find fallback image based on index
                    const imgIndex = Array.from(document.querySelectorAll('img')).indexOf(this);
                    const fallbackIndex = imgIndex % fallbackImages.length;
                    if (this.src !== fallbackImages[fallbackIndex]) {
                        this.src = fallbackImages[fallbackIndex];
                    }
                });
            });
        });
    </script>
</body>
</html>