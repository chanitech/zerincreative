@php
    $functions = [
        ['Organise', 'Structure information, records, people, departments and responsibilities.'],
        ['Connect', 'Bring users, departments and information together through communication and workflows.'],
        ['Manage', 'Coordinate daily activities, assigned duties and administrative processes.'],
        ['Monitor', 'Track student development, academic progress, staff activities and institutional operations.'],
        ['Analyse', 'Explore patterns and performance to support informed decisions.'],
    ];

    $modules = [
        ['students', 'Student Management', 'Admissions, student profiles, guardian information, class allocation and student records.'],
        ['academic', 'Academic Management', 'Curriculum planning, topic allocation, assessments, results and academic progress.'],
        ['counselling', 'Counselling Office', 'Student cases, counselling records, classroom guidance and follow-ups.'],
        ['finance', 'Treasurer Office', 'Fees, payments, invoices, income, expenditure, inventory and payroll.'],
        ['staff', 'HR & Staff Management', 'Staff records, attendance, leave, responsibilities and institutional communication.'],
        ['library', 'Library Management', 'Cataloguing, collections, borrowing, returns and due dates.'],
        ['transport', 'Transport Management', 'Vehicles, routes, transport fees and related records.'],
        ['notice', 'School Notice Board', 'Announcements, notices and updates for the school community.'],
        ['ai', 'AI Insights & Assistant', 'Explore authorised school information and generate useful summaries through natural-language questions.'],
        ['feedback', 'Suggestions & Complaints', 'Receive, review and follow up suggestions, feedback and complaints, including anonymous submissions.'],
    ];
@endphp

<x-layouts.app page="products" title="Our Products" description="Discover digital products developed by ZARIN Creative, including ShulePRO school management system.">
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">A DIGITAL PRODUCT BY ZARIN CREATIVE</p>
            <h1>Ideas developed into<br><em>digital solutions.</em></h1>
            <p>We develop digital products that address practical challenges and create meaningful value. ShulePRO is our integrated school management and performance platform, designed to bring essential school operations into one connected environment.</p>
        </div>
    </section>

    <section class="shulepro-section section-pad">
        <div class="container shulepro-layout">
            <div class="shulepro-copy">
                <x-shulepro-brand class="large" />
                <p class="eyebrow dark">CONNECTED MODULES. COORDINATED SCHOOL MANAGEMENT.</p>
                <h2>Bring your school's essential operations <em>together.</em></h2>
                <p>ShulePRO brings essential school departments, people and operational responsibilities together through dedicated, connected modules. It helps schools organise information, coordinate daily activities, strengthen communication and gain greater visibility across the institution.</p>
                <a class="btn btn-primary" href="{{ route('contact', ['service' => 'ShulePRO']) }}">Request a Demonstration <span aria-hidden="true">↗</span></a>
            </div>
            <figure class="shulepro-visual">
                <x-shulepro-dashboard />
                <figcaption>ShulePRO · School Management Dashboard</figcaption>
            </figure>
        </div>
    </section>

    <section class="product-benefits section-pad">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow dark">DESIGNED FOR CONNECTED OPERATIONS</p>
                    <h2>One institution.<br><em>Five connected functions.</em></h2>
                </div>
                <p>Organise, Connect, Manage, Monitor and Analyse, five functions that help schools coordinate their operations and make better use of institutional information.</p>
            </div>
            <div class="function-flow">
                <div class="function-flow-line" aria-hidden="true"></div>
                <div class="function-grid">
                    @foreach ($functions as [$title, $text])
                        <div class="function-card"><span>0{{ $loop->iteration }}</span><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
                    @endforeach
                </div>
                <p class="function-flow-note">Five functions. One connected institutional workflow.</p>
            </div>
        </div>
    </section>

    <section class="future-products section-pad">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow dark">CONNECTED SCHOOL OPERATIONS</p>
                    <h2>Essential Operations.<br><em>One Connected Platform.</em></h2>
                </div>
                <p>Each module serves a dedicated operational purpose while sharing relevant information with the wider institution. Together, they help school teams coordinate responsibilities, communicate and maintain a clearer view of daily operations.</p>
            </div>
            <div class="module-intro-visual">
                <div class="module-intro-image"><x-shulepro-dashboard /></div>
                <div class="module-intro-copy">
                    <p class="eyebrow dark">A CONNECTED SCHOOL ENVIRONMENT</p>
                    <h3>Every department has a role. <em>Every connection matters.</em></h3>
                    <p>From academic coordination and student records to finance, staff, transport and communication, ShulePRO brings essential school operations into one coordinated environment.</p>
                </div>
            </div>
            <div class="module-network">
                <span class="network-core"><img src="{{ asset('assets/images/products/shulepro/logo.webp') }}" alt="ShulePRO" width="480" height="436" loading="lazy"></span>
                <span class="network-caption">ONE CONNECTED SCHOOL ENVIRONMENT</span>
            </div>
            <div class="module-grid">
                @foreach ($modules as [$icon, $title, $text])
                    <article class="module-card">
                        <div class="module-icon"><x-module-icon :name="$icon" /></div>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </article>
                @endforeach
            </div>
            <p class="product-attribution">A product by <strong>ZARIN Creative</strong> in collaboration with <strong>CHANI Technologies</strong>.</p>
        </div>
    </section>
</x-layouts.app>
