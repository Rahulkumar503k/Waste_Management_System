@extends('layouts.app')

@section('content')
<style>
    /* Awareness Page Custom CSS */
    .hero-section {
        position: relative;
        background: url('https://i.pinimg.com/1200x/4d/23/86/4d238672b0f8855eb5437bf2b550b4c0.jpg') no-repeat center center/cover;
        min-height: 50vh;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    .hero-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8));
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: white;
        padding: 2rem;
    }
    
    .hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
    }
    .hover-card .card-img-top {
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .hover-card:hover .card-img-top {
        transform: scale(1.05);
    }

    .step-box {
        background-color: var(--c-lightest);
        border-radius: 12px;
        padding: 2rem;
        height: 100%;
        border-top: 4px solid var(--c-medium);
        transition: all 0.3s;
    }
    .step-box:hover {
        background-color: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .dos-donts-section {
        border-radius: 12px;
        overflow: hidden;
    }
    .bg-do { background-color: rgba(16, 185, 129, 0.1); border-left: 4px solid #10b981; }
    .bg-dont { background-color: rgba(239, 68, 68, 0.1); border-left: 4px solid #ef4444; }

    .impact-section {
        background: url('https://images.unsplash.com/photo-1621451537084-3c1ee5abf01a?auto=format&fit=crop&q=80&w=1200') no-repeat center center/cover;
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        color: white;
    }
    .impact-overlay {
        background: rgba(0,0,0,0.7);
        padding: 3rem 2rem;
    }

    .cta-banner {
        background: linear-gradient(135deg, var(--c-medium), var(--c-dark));
        color: white;
        border-radius: 12px;
        padding: 3rem 2rem;
        text-align: center;
    }

    /* Dark Mode Support */
    body.dark-mode .step-box { background-color: #1e293b; color: #f8fafc; border-top-color: var(--c-medium); }
    body.dark-mode .step-box:hover { background-color: #0f172a; }
    body.dark-mode .bg-do { background-color: rgba(16, 185, 129, 0.2); }
    body.dark-mode .bg-dont { background-color: rgba(239, 68, 68, 0.2); }
    body.dark-mode .card { background-color: #1e1e1e; border-color: #333; }
</style>

<!-- 1. HERO SECTION -->
<section class="hero-section shadow-sm mt-3">
    <div class="hero-overlay">
        <h1 class="display-4 fw-bold mb-3"><i class="bi bi-globe-americas text-success"></i> Smart Waste Management</h1>
        <p class="lead w-75">Waste management is the systematic collection, transportation, and disposal of garbage. Proper waste management protects the environment, prevents diseases, and builds a sustainable future.</p>
        <span class="badge bg-success p-2 fs-6 mt-3">Learn. Act. Impact.</span>
    </div>
</section>

<!-- 2. TYPES OF WASTE -->
<section class="mb-5">
    <h2 class="fw-bold mb-4" style="color: var(--c-darkest); border-bottom: 2px solid var(--c-medium); padding-bottom: 10px; display: inline-block;">Understanding Waste Types</h2>
    <p class="text-muted mb-4">Segregating waste at the source is the fundamental step to effective recycling.</p>
    
    <div class="row g-4">
        <!-- Wet Waste -->
        <div class="col-md-6 col-lg-4">
            <div class="card hover-card border-0 shadow-sm h-100">
                <img src="https://i.pinimg.com/1200x/0d/cb/f0/0dcbf0e896ddd991262b99a63e3b5469.jpg" class="card-img-top" alt="Wet Waste">
                <div class="card-body">
                    <h5 class="fw-bold text-success"><i class="bi bi-apple me-2"></i> Wet (Biodegradable)</h5>
                    <p class="text-muted small">Organic matter like food scraps, vegetable peels, and garden waste. This decomposes naturally and can be turned into rich compost.</p>
                </div>
            </div>
        </div>
        <!-- Dry Waste -->
        <div class="col-md-6 col-lg-4">
            <div class="card hover-card border-0 shadow-sm h-100">
                <img src="https://images.unsplash.com/photo-1595278069441-2cf29f8005a4?auto=format&fit=crop&q=80&w=600" class="card-img-top" alt="Dry Waste">
                <div class="card-body">
                    <h5 class="fw-bold text-primary"><i class="bi bi-box me-2"></i> Dry (Recyclable)</h5>
                    <p class="text-muted small">Items like paper, plastic bottles, glass, and metal. These do not decompose easily but are highly recyclable if kept clean and dry.</p>
                </div>
            </div>
        </div>
        <!-- Hazardous -->
        <div class="col-md-6 col-lg-4">
            <div class="card hover-card border-0 shadow-sm h-100">
                <img src="https://i.pinimg.com/1200x/ab/68/96/ab68963897fe6cf6e181a71138c032fd.jpg" class="card-img-top" alt="Hazardous Waste">
                <div class="card-body">
                    <h5 class="fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i> Hazardous</h5>
                    <p class="text-muted small">Toxic materials like paints, batteries, chemicals, and bulbs. These require special disposal facilities to prevent soil and water contamination.</p>
                </div>
            </div>
        </div>
        <!-- E-Waste -->
        <div class="col-md-6 col-lg-6">
            <div class="card hover-card border-0 shadow-sm h-100 flex-row">
                <img src="https://i.pinimg.com/1200x/df/8b/90/df8b90bf595eb50bd88d803396c01dfa.jpg" class="w-25 object-fit-cover rounded-start" alt="E-Waste">
                <div class="card-body">
                    <h5 class="fw-bold text-info"><i class="bi bi-pc-display me-2"></i> Electronic (E-Waste)</h5>
                    <p class="text-muted small mb-0">Old phones, broken laptops, circuits, and cables. E-waste contains heavy metals that are highly damaging but also precious metals that can be reclaimed.</p>
                </div>
            </div>
        </div>
        <!-- Medical Waste -->
        <div class="col-md-6 col-lg-6">
            <div class="card hover-card border-0 shadow-sm h-100 flex-row">
                <img src="https://i.pinimg.com/736x/c9/b0/1b/c9b01b51bc8fdba72e51b2333a4c2791.jpg" class="w-25 object-fit-cover rounded-start" alt="Medical Waste">
                <div class="card-body">
                    <h5 class="fw-bold text-warning"><i class="bi bi-bandaid me-2"></i> Medical (Biomedical)</h5>
                    <p class="text-muted small mb-0">Used syringes, bandages, and expired medicines. Must be incinerated or handled strictly by professionals to stop infections.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. 3R PRINCIPLE -->
<section class="mb-5 bg-light p-4 rounded-3 shadow-sm border" style="background-color: var(--c-lightest) !important;">
    <div class="text-center mb-4">
        <h3 class="fw-bold" style="color: var(--c-darkest)">The Golden Rule: 3R Principle</h3>
    </div>
    <div class="row text-center g-4">
        <div class="col-md-4">
            <div class="p-3">
                <div class="bg-white rounded-circle shadow-sm d-inline-flex justify-content-center align-items-center mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-arrow-down-circle text-primary fs-1"></i>
                </div>
                <h4 class="fw-bold">Reduce</h4>
                <p class="small text-muted">Minimize the amount of waste you generate by avoiding single-use plastics and buying only what you need.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3">
                <div class="bg-white rounded-circle shadow-sm d-inline-flex justify-content-center align-items-center mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-arrow-repeat text-success fs-1"></i>
                </div>
                <h4 class="fw-bold">Reuse</h4>
                <p class="small text-muted">Use items multiple times. Opt for cloth bags, refillable water bottles, and glass jars instead of throwing them away.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3">
                <div class="bg-white rounded-circle shadow-sm d-inline-flex justify-content-center align-items-center mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-recycle text-info fs-1"></i>
                </div>
                <h4 class="fw-bold">Recycle</h4>
                <p class="small text-muted">Process old materials to make new ones. Always put paper, clean plastics, and metals in the recycling bin.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4. HOW TO MANAGE WASTE -->
<section class="mb-5">
    <h3 class="fw-bold mb-4" style="color: var(--c-darkest)">How to Manage Waste at Home</h3>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="step-box shadow-sm">
                <h5 class="fw-bold text-dark"><span class="badge bg-dark rounded-circle me-2">1</span> Segregation</h5>
                <p class="small text-muted mt-3">Keep two separate bins in your house. A green bin for wet/food waste, and a blue bin for dry/recyclable waste. Never mix them!</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="step-box shadow-sm">
                <h5 class="fw-bold text-dark"><span class="badge bg-dark rounded-circle me-2">2</span> Composting</h5>
                <p class="small text-muted mt-3">Turn your wet waste into nutrient-rich soil! Use a small pot or compost bin on your balcony to decompose vegetable peels and tea leaves over time.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="step-box shadow-sm">
                <h5 class="fw-bold text-dark"><span class="badge bg-dark rounded-circle me-2">3</span> Safe Disposal</h5>
                <p class="small text-muted mt-3">For broken glass or sharp objects, wrap them securely in newspaper before tossing. Hand over e-waste only to certified local collection drives.</p>
            </div>
        </div>
    </div>
</section>

<!-- 5 & 6. DO'S AND DON'TS / SMART TIPS -->
<div class="row mb-5 g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100 p-4 bg-do">
            <h4 class="fw-bold text-success mb-3"><i class="bi bi-check-circle-fill"></i> DO's</h4>
            <ul class="list-unstyled mb-0 text-dark">
                <li class="mb-2">✅ Carry your own reusable cloth/jute bags for shopping.</li>
                <li class="mb-2">✅ Rinse plastic containers before tossing them in recycling.</li>
                <li class="mb-2">✅ Donate old clothes and usable toys to charity.</li>
                <li class="mb-2">✅ Buy products with minimal or biodegradable packaging.</li>
            </ul>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100 p-4 bg-dont">
            <h4 class="fw-bold text-danger mb-3"><i class="bi bi-x-circle-fill"></i> DON'Ts</h4>
            <ul class="list-unstyled mb-0 text-dark">
                <li class="mb-2">❌ Never burn plastic waste (releases toxic carcinogens).</li>
                <li class="mb-2">❌ Don't flush sanitary products or wipes down the toilet.</li>
                <li class="mb-2">❌ Avoid dumping garbage in empty plots or street corners.</li>
                <li class="mb-2">❌ Don't mix e-waste or batteries in your regular dustbin.</li>
            </ul>
        </div>
    </div>
</div>

<!-- 7. IMPACT OF POOR MANAGEMENT -->
<section class="impact-section shadow-sm mb-5">
    <div class="impact-overlay">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="fw-bold mb-3"><i class="bi bi-exclamation-triangle text-warning"></i> The Cost of Ignorance</h3>
                <p class="mb-2 opacity-75">When waste is dumped indiscriminately, it eventually finds its way into drains, rivers, and oceans. This leads to severe soil and water contamination.</p>
                <ul class="mt-3 opacity-100 mb-0">
                    <li>Blocks drainage systems causing urban flooding.</li>
                    <li>Breeds mosquitoes leading to Dengue and Malaria.</li>
                    <li>Microplastics enter the human food chain through fish and salt.</li>
                </ul>
            </div>
            <div class="col-md-4 text-center mt-4 mt-md-0">
                <div class="bg-danger bg-opacity-25 border border-danger p-3 rounded-circle d-inline-block">
                    <i class="bi bi-virus fs-1 text-white"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. GOVERNMENT INITIATIVES & INTERACTIVE -->
<div class="row mb-5 g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="row g-0 h-100">
                <div class="col-md-5">
                    <img src="https://i.pinimg.com/736x/37/59/ce/3759cebfa17d69e78f4e7b76de45eac8.jpg" class="img-fluid rounded-start h-100 object-fit-cover" alt="Clean Streets">
                </div>
                <div class="col-md-7">
                    <div class="card-body p-4 h-100 d-flex flex-column justify-content-center">
                        <h4 class="fw-bold text-dark">Government Initiatives 🇮🇳</h4>
                        <hr class="mb-4">
                        
                        <h6 class="fw-bold text-primary"><i class="bi bi-shield-check me-2"></i>Swachh Bharat Abhiyan</h6>
                        <p class="text-muted small mb-3" style="text-align: justify; line-height: 1.6;">A nationwide campaign initiated by the Government of India to eliminate open defecation and improve solid waste management. It is currently recognized as the world's largest and most ambitious cleanliness drive.</p>
                        
                        <h6 class="fw-bold text-primary"><i class="bi bi-slash-circle me-2"></i>Single-Use Plastic Ban</h6>
                        <p class="text-muted small mb-3" style="text-align: justify; line-height: 1.6;">A strict legislative ban placed on the manufacture, import, stocking, distribution, sale, and use of identified single-use plastic items, which possess extremely low utility and high environmental littering potential.</p>

                        <h6 class="fw-bold text-primary"><i class="bi bi-recycle me-2"></i>Solid Waste Management Rules (2016)</h6>
                        <p class="text-muted small mb-3" style="text-align: justify; line-height: 1.6;">Mandates the strict segregation of waste directly at the source into discrete dry, wet, and hazardous categories before transfer, drastically improving municipal recycling efficiency and resource recovery.</p>

                        <h6 class="fw-bold text-primary"><i class="bi bi-lightning-charge me-2"></i>Waste-to-Energy (WtE) Projects</h6>
                        <p class="text-muted small mb-0" style="text-align: justify; line-height: 1.6;">Significant government subsidies and structured infrastructure initiatives aimed at actively converting non-recyclable dry domestic waste into electricity and biogas, aggressively reducing the heavy burden on local landfills.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Interactive "Did you know?" -->
        <div class="card shadow-sm border-0 h-100" style="background-color: #fffbeb; border-top: 4px solid #f59e0b !important;">
            <div class="card-body p-4 d-flex flex-column justify-content-center text-center">
                <i class="bi bi-lightbulb-fill text-warning fs-1 mb-3"></i>
                <h5 class="fw-bold text-dark">Did you know?</h5>
                <p class="small text-muted mt-2">A single plastic bottle can take up to <strong>450 years</strong> to decompose in a landfill. That means every piece of plastic ever made still exists in some form today.</p>
                <div class="mt-2 text-warning fw-bold">Be part of the solution!</div>
            </div>
        </div>
    </div>
</div>

<!-- 9. CALL TO ACTION -->
<section class="cta-banner shadow mb-2">
    <i class="bi bi-stars fs-1 mb-3 text-warning"></i>
    <h2 class="fw-bold">Ready to make a difference?</h2>
    <p class="lead w-75 mx-auto opacity-75 mb-4">You have the knowledge to help your community. Spotted an overflowing bin or an illegal dump? Report it instantly and earn engagement points.</p>
    <a href="{{ route('complaints.create') }}" class="btn btn-warning btn-lg fw-bold text-dark shadow-sm px-5 rounded-pill"><i class="bi bi-plus-circle me-2"></i>Create a Complaint</a>
</section>

@endsection
