{{-- Use the shared navigation, footer, and Email HOD button. --}}
@extends ('layouts.portal>')

{{-- Set the page title used in the browser tab. --}}
@section ('title', 'Admissions')

{{-- Start the content that the layout places inside <main>. --}}
@section('content')
     {{-- Reuse the portal's card styling for the admissions content. --}}
    <section class = "card">
    {{-- Display the main page heading and introduce the programme. --}}
    <h1>Admissions</h1>
         <p>Learn how to apply for the BSc in Information Technology at UCC.</p>
         {{-- Group the standard entry requirements in a bulleted list. --}}
        <h2>Standard entry for Jamaican applicants</h2>
        <ul>
            <li>At least five GCE or CSEC subjects, including English Language and Mathematics.</li>
            <li>Accepted grades are GCE A–C or CSEC 1–3. CSEC Grade 3 must have been earned from 1998 onward.</li>
            <li>Applicants with four CXC subjects may apply while completing the outstanding subjects.</li>
        </ul>

        {{-- Explain the mature entry option and list the required documents. --}}
        <h2>Mature entry</h2>
        <p>
            Applicants must be at least 25 years old and have at least five years
            of work experience. UCC requires academic qualifications, a résumé,
            a job letter, and three professional references.
        </p>

        {{-- Link to UCC's official page for the full programme requirements. --}}
        <p>
            <a href="https://www.ucc.edu.jm/index.php/programmes/tm/bsc-in-information-technology">
                View full programme requirements
            </a>
        </p>

        {{-- Use the existing button style for the link to UCC's application page. --}}
        <a class="btn" href="https://www.ucc.edu.jm/apply/undergraduate">
            Apply online at UCC
        </a>
    </section>
{{-- End the content section. --}}
@endsection
    
    
    