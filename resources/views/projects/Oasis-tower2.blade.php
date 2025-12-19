<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Oasis Tower 2 - An iconic mixed-use development in Dubai by Globecon Construction">
    <title>Oasis Tower 2 - Globecon Construction</title>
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
                        'slate': '#2d3748'
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.8s ease-in-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'float': 'float 6s ease-in-out infinite',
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
        
        .gradient-border {
            position: relative;
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.1), rgba(245, 230, 202, 0.05));
            border: 1px solid transparent;
        }
        
        .gradient-border::before {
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
    $title = 'Oasis Tower 2';
    $subtitle = 'A visionary mixed-use development combining residential towers and a luxury mall — redefining urban living in Dubai.';
    $heroImage = asset('images/projects/oasis 1.jpg');
    
    $description = "The Oasis Tower 2 is an iconic multi-tower development by Globecon Construction, strategically located in Al Barsha South Third (Arjan – Dubai). This ambitious project includes four high-rise towers integrated with a luxury retail mall, offering an exceptional blend of living, leisure, and lifestyle. With over 2.1 million square feet of built-up area, the development exemplifies Globecon's excellence in delivering large-scale urban infrastructure that balances design sophistication with construction efficiency. Commissioned by Aqua Skyline Investment Limited and guided by Chawla Architectural & Consulting Engineers, this project sets a new benchmark in contemporary urban architecture.";
    
    $highlights = [
      'Location: Al Barsha South Third (Arjan - Dubai)',
      'Configuration: 4 Towers + Mall',
      'Built-Up Area: 2,126,529.8 Sqft',
      'Plot No: 6731296',
      'Client: Aqua Skyline Investment Limited',
      'Consultant: Chawla Architectural & Consulting Engineers'
    ];
    
    $gallery = [
      'images/projects/oasis 1.jpg',
      'images/projects/oasis 2.jpg',
      'images/projects/unnamed (1).webp',
      'images/projects/oasis 3.jpg',
      'images/projects/oasis 4.webp',
      'images/projects/unnamed.webp',
      'images/projects/oasis 1.jpg',
      'images/projects/oasis 2.jpg',
      'images/projects/unnamed (1).webp'
    ];
    @endphp

    <!-- Hero Section -->
    <section class="relative pt-20">
        <div class="relative min-h-screen">
            <!-- Hero Background with Parallax Effect -->
            <div class="absolute inset-0 overflow-hidden">
                <img src="{{ $heroImage }}" alt="{{ $title }}" 
                     class="w-full h-full object-cover scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-darker via-darker/80 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-darker/90 to-transparent"></div>
                <div class="absolute inset-0" style="background: radial-gradient(circle at 30% 20%, transparent 0%, #050505 70%);"></div>
            </div>
            
            <!-- Animated Floating Elements -->
            <div class="absolute top-1/4 left-10 w-4 h-4 bg-gold rounded-full animate-float opacity-30"></div>
            <div class="absolute bottom-1/3 right-20 w-6 h-6 bg-gold/20 rounded-full animate-float animation-delay-1000 opacity-20"></div>
            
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
                                <i class="fas fa-map-marker-alt mr-2"></i>{{ $title }}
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
                            <div class="text-gold text-sm font-semibold uppercase tracking-wider mb-2">
                                <i class="fas fa-vector-square mr-2"></i>Built Area
                            </div>
                            <div class="text-4xl font-bold text-white">2.1M+ <span class="text-lg">Sqft</span></div>
                        </div>
                        <div class="glass-effect rounded-2xl p-6 min-w-[200px] hover-lift stat-glow">
                            <div class="text-gold text-sm font-semibold uppercase tracking-wider mb-2">
                                <i class="fas fa-building mr-2"></i>Towers
                            </div>
                            <div class="text-4xl font-bold text-white">4 <span class="text-lg">Towers</span></div>
                        </div>
                        <div class="glass-effect rounded-2xl p-6 min-w-[200px] hover-lift stat-glow">
                            <div class="text-gold text-sm font-semibold uppercase tracking-wider mb-2">
                                <i class="fas fa-map-marker-alt mr-2"></i>Location
                            </div>
                            <div class="text-4xl font-bold text-white">Dubai</div>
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
                        <span class="gradient-text">Project</span> Overview
                    </h2>
                </div>
                
                <div class="glass-effect rounded-3xl p-10 mb-16 gradient-border">
                    <p class="text-xl text-gray-300 leading-relaxed mb-8">
                        {{ $description }}
                    </p>
                    
                    <!-- Highlight Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                        <div class="text-center p-6">
                            <div class="text-5xl font-bold text-gold mb-2">4+</div>
                            <div class="text-gray-400 uppercase text-sm tracking-wider">Residential Towers</div>
                        </div>
                        <div class="text-center p-6">
                            <div class="text-5xl font-bold text-gold mb-2">2.1M</div>
                            <div class="text-gray-400 uppercase text-sm tracking-wider">Square Feet</div>
                        </div>
                        <div class="text-center p-6">
                            <div class="text-5xl font-bold text-gold mb-2">1</div>
                            <div class="text-gray-400 uppercase text-sm tracking-wider">Integrated Mall</div>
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
                        <span class="gradient-text">Visual</span> Journey
                    </h2>
                    <p class="text-xl text-gray-400 max-w-3xl mx-auto">
                        Explore the architectural excellence and visionary design of Oasis Tower 2 through our comprehensive gallery
                    </p>
                </div>

                <!-- Large Main Gallery -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                    @if(isset($gallery[0]))
                    <div class="relative overflow-hidden rounded-3xl hover-lift group">
                        <div class="aspect-[16/9] overflow-hidden">
                            <img src="{{ asset($gallery[0]) }}" 
                                 alt="Oasis Tower 2 Main View"
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000">
                        </div>
                        <div class="absolute inset-0 image-overlay flex items-end p-10">
                            <div>
                                <div class="text-gold text-sm font-semibold uppercase tracking-wider mb-2">Featured Image</div>
                                <h3 class="text-3xl font-bold text-white">Architectural Masterpiece</h3>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @if(isset($gallery[1]))
                    <div class="relative overflow-hidden rounded-3xl hover-lift group">
                        <div class="aspect-[16/9] overflow-hidden">
                            <img src="{{ asset($gallery[1]) }}" 
                                 alt="Oasis Tower 2 Tower Design"
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000">
                        </div>
                        <div class="absolute inset-0 image-overlay flex items-end p-10">
                            <div>
                                <div class="text-gold text-sm font-semibold uppercase tracking-wider mb-2">Tower Design</div>
                                <h3 class="text-3xl font-bold text-white">Modern Elegance</h3>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Grid Gallery -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach(array_slice($gallery, 2) as $index => $image)
                    <div class="relative overflow-hidden rounded-2xl hover-lift group cursor-pointer">
                        <div class="aspect-square overflow-hidden">
                            <img src="{{ asset($image) }}" 
                                 alt="Oasis Tower 2 Gallery {{ $index + 3 }}"
                                 class="w-full h-full object-cover transform group-hover:scale-125 transition-transform duration-700">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <div class="text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                <div class="text-xs font-semibold text-gold mb-1">View {{ $index + 3 }}</div>
                                <div class="font-medium">Oasis Tower 2</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Gallery Stats -->
                <div class="mt-12 glass-effect rounded-2xl p-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-2xl font-bold text-white mb-2">Gallery Overview</h4>
                            <p class="text-gray-400">{{ count($gallery) }} High-resolution Images</p>
                        </div>
                        <button class="px-6 py-3 bg-gold text-dark font-bold rounded-lg hover:bg-light-gold transition-all hover-lift">
                            <i class="fas fa-expand mr-2"></i> View Full Gallery
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Highlights & Features -->
        <section class="container mx-auto px-6 lg:px-8 mb-24">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                    <!-- Highlights -->
                    <div class="lg:col-span-2">
                        <div class="mb-12">
                            <h2 class="text-5xl font-bold text-white mb-8">
                                <span class="gradient-text">Project</span> Highlights
                            </h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                @foreach($highlights as $highlight)
                                <div class="glass-effect rounded-2xl p-8 hover-lift">
                                    <div class="flex items-start">
                                        <div class="w-12 h-12 bg-gold/10 rounded-xl flex items-center justify-center mr-4">
                                            <i class="fas fa-check text-gold text-lg"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-xl font-bold text-white mb-2">{{ explode(':', $highlight)[0] }}</h4>
                                            <p class="text-gray-400">{{ explode(':', $highlight)[1] ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Features -->
                        <div>
                            <h2 class="text-5xl font-bold text-white mb-8">
                                <span class="gradient-text">Key</span> Features
                            </h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="gradient-border rounded-2xl p-8 hover-lift">
                                    <div class="w-16 h-16 bg-gold/10 rounded-2xl flex items-center justify-center mb-6">
                                        <i class="fas fa-building text-gold text-2xl"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold text-white mb-4">Premium Residential Towers</h3>
                                    <p class="text-gray-400">Four architecturally stunning high-rise towers with luxury apartments featuring panoramic views and premium finishes.</p>
                                </div>
                                
                                <div class="gradient-border rounded-2xl p-8 hover-lift">
                                    <div class="w-16 h-16 bg-gold/10 rounded-2xl flex items-center justify-center mb-6">
                                        <i class="fas fa-shopping-bag text-gold text-2xl"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold text-white mb-4">Integrated Luxury Mall</h3>
                                    <p class="text-gray-400">State-of-the-art shopping destination with international brands, gourmet dining, and entertainment venues.</p>
                                </div>
                                
                                <div class="gradient-border rounded-2xl p-8 hover-lift">
                                    <div class="w-16 h-16 bg-gold/10 rounded-2xl flex items-center justify-center mb-6">
                                        <i class="fas fa-map-marked-alt text-gold text-2xl"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold text-white mb-4">Prime Dubai Location</h3>
                                    <p class="text-gray-400">Strategically situated in Al Barsha South Third with excellent connectivity to business districts and attractions.</p>
                                </div>
                                
                                <div class="gradient-border rounded-2xl p-8 hover-lift">
                                    <div class="w-16 h-16 bg-gold/10 rounded-2xl flex items-center justify-center mb-6">
                                        <i class="fas fa-leaf text-gold text-2xl"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold text-white mb-4">Sustainable Design</h3>
                                    <p class="text-gray-400">Eco-friendly technologies and energy-efficient systems for minimal environmental impact and maximum comfort.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="sticky top-32 space-y-8">
                            <!-- Project Info -->
                            <div class="gradient-border rounded-3xl p-8">
                                <h3 class="text-2xl font-bold text-white mb-6">
                                    <i class="fas fa-info-circle text-gold mr-3"></i>Project Details
                                </h3>
                                <div class="space-y-6">
                                    <div>
                                        <div class="text-sm text-gray-400 mb-1">Status</div>
                                        <div class="text-lg font-semibold text-white">Under Construction</div>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-400 mb-1">Completion</div>
                                        <div class="text-lg font-semibold text-white">Q4 2025</div>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-400 mb-1">Project Type</div>
                                        <div class="text-lg font-semibold text-white">Mixed-Use Development</div>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-400 mb-1">Investment</div>
                                        <div class="text-lg font-semibold text-gold">AED 1.2 Billion</div>
                                    </div>
                                </div>
                            </div>

                            <!-- CTA Card -->
                            <div class="bg-gradient-to-br from-gold/20 to-transparent rounded-3xl p-8 border border-gold/30">
                                <h3 class="text-2xl font-bold text-white mb-4">Interested in this Project?</h3>
                                <p class="text-gray-300 mb-6">
                                    Contact our project team for detailed information, investment opportunities, or partnership inquiries.
                                </p>
                                <a href="/contact" 
                                   class="w-full inline-flex items-center justify-center px-6 py-4 bg-gold text-dark font-bold rounded-xl hover:bg-light-gold transition-all duration-300 hover-lift shadow-lg">
                                    <i class="fas fa-paper-plane mr-3"></i>Request Information
                                </a>
                            </div>

                            <!-- Back to Projects -->
                            <div class="glass-effect rounded-3xl p-8">
                                <h4 class="text-xl font-bold text-white mb-4">Explore More</h4>
                                <p class="text-gray-400 mb-6">
                                    Discover our diverse portfolio of landmark developments.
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

        <!-- Stats Section -->
        <section class="container mx-auto px-6 lg:px-8 mb-24">
            <div class="max-w-6xl mx-auto text-center">
                <h2 class="text-5xl font-bold text-white mb-16">
                    <span class="gradient-text">By The</span> Numbers
                </h2>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="p-8">
                        <div class="text-6xl font-bold text-gold mb-4 text-glow">4</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Residential Towers</div>
                    </div>
                    <div class="p-8">
                        <div class="text-6xl font-bold text-gold mb-4 text-glow">2.1M</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Square Feet Area</div>
                    </div>
                    <div class="p-8">
                        <div class="text-6xl font-bold text-gold mb-4 text-glow">300+</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Luxury Apartments</div>
                    </div>
                    <div class="p-8">
                        <div class="text-6xl font-bold text-gold mb-4 text-glow">150</div>
                        <div class="text-gray-400 uppercase text-sm tracking-wider">Retail Outlets</div>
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
                        Building landmarks that define skylines and communities across the globe.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-slate hover:bg-gold transition-colors flex items-center justify-center">
                            <i class="fab fa-linkedin-in text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate hover:bg-gold transition-colors flex items-center justify-center">
                            <i class="fab fa-twitter text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate hover:bg-gold transition-colors flex items-center justify-center">
                            <i class="fab fa-instagram text-white"></i>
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
                            Dubai, UAE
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
                    <h4 class="text-lg font-bold text-white mb-6">Newsletter</h4>
                    <p class="text-gray-400 mb-4">Subscribe to our newsletter for updates</p>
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
                <p>© {{ date('Y') }} Globecon Construction. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <button id="backToTop" class="fixed bottom-8 right-8 w-12 h-12 bg-gold text-dark rounded-full shadow-lg hover:bg-light-gold transition-all hover-lift hidden">
        <i class="fas fa-chevron-up"></i>
    </button>

    <script>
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
            
            // Image gallery modal (basic implementation)
            document.querySelectorAll('.group.cursor-pointer').forEach(image => {
                image.addEventListener('click', function() {
                    const imgSrc = this.querySelector('img').src;
                    // Create modal
                    const modal = document.createElement('div');
                    modal.className = 'fixed inset-0 bg-black/95 z-50 flex items-center justify-center p-4';
                    modal.innerHTML = `
                        <div class="relative max-w-6xl max-h-[90vh]">
                            <img src="${imgSrc}" class="max-h-[80vh] object-contain rounded-lg">
                            <button class="absolute top-4 right-4 text-2xl text-white hover:text-gold">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    `;
                    
                    document.body.appendChild(modal);
                    
                    // Close modal
                    modal.querySelector('button').addEventListener('click', () => {
                        document.body.removeChild(modal);
                    });
                    
                    modal.addEventListener('click', (e) => {
                        if (e.target === modal) {
                            document.body.removeChild(modal);
                        }
                    });
                });
            });
            
            // View Full Gallery button
            document.querySelector('button:contains("View Full Gallery")').addEventListener('click', function() {
                // Show first image in modal
                const firstImage = document.querySelector('.group.cursor-pointer img');
                if (firstImage) {
                    firstImage.parentElement.parentElement.click();
                }
            });
            
            // Parallax effect for hero
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const hero = document.querySelector('.hero-background');
                if (hero) {
                    hero.style.transform = `translateY(${scrolled * 0.5}px)`;
                }
            });
        });
    </script>
</body>
</html>