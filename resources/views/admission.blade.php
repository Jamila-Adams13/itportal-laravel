{{-- Use the shared navigation, footer, and Email HOD button. --}}
@extends ('layouts.portal')

{{-- Set the page title used in the browser tab. --}}
@section ('title', 'Admissions')

{{-- Start the content that the layout places inside <main>. --}}
@section('content')
     {{-- Reuse the portal's card styling for the admissions content. --}}
    <section class = "card admission-card"        style="box-sizing: border-box; width: calc(100% - 32px); max-width: 680px; margin: 32px auto; padding: 24px; line-height: 1.65;">
    {{-- Display the main page heading and introduce the programme. --}}
    <h2>ENTRY REQUIREMENTS FOR JAMAICAN STUDENTS</h2>
                <p>To be unconditionally admitted into UCC undergraduate programmes,
                    applicants must possess a minimum of <strong>five (5) subjects at the GCE or
                    CSEC level</strong> (including mandatory English Language and Mathematics) at
                    grades A, B, C or 1, 2, 3 respectively. A CSEC Grade 3 must
                    have been obtained since 1998.
                </p>
                <p>Candidates with <strong>four (4) CXCs</strong> may apply pending outstanding subjects
                    or may opt to complete UCC replacement courses: Core Mathematics,
                    English for Academic Purposes, and Fundamentals of Accounting.
                </p>
                <p>Applicants may apply under the Mature Entry option. Candidates must
                    be at least 25 years old with a minimum of five (5) years of work
                    experience. Academic qualifications, résumé, job letter, and three
                    professional references are required.
                </p>



        {{-- Use the existing button style for the link to UCC's application page. --}}
        <div style="margin-top: 24px; text-align: center;">
        <a class="btn" href="https://www.ucc.edu.jm/apply/undergraduate">
            Apply online at UCC
        </a>
        </div>
    </section>
{{-- End the content section. --}}
@endsection


