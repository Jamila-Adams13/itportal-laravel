{{-- Use the shared navigation, footer, and Email HOD button. --}}
@extends ('layouts.portal')

{{-- Set the page title used in the browser tab. --}}
@section ('title', 'Admissions')

{{-- Start the content that the layout places inside <main>. --}}
@section('content')
    <section>
        <div class = "undergrad-card">
            <h2>ENTRY REQUIREMENTS FOR JAMAICAN STUDENTS</h2>
            <p>To be unconditionally admitted into UCC undergraduate programmes,
                applicants must possess a minimum of <strong>five (5) subjects at the GCE or
                CSEC level</strong> (including mandatory English Language and Mathematics) at
                grades A, B, C or 1, 2, 3 respectively. A CSEC Grade 3 must 
                have been obtained since 1998.
            </p>
            <p>Candidates with <strong>four (4) CXCs</strong> may apply pending outstanding
                subjects or may opt to complete UCC replacement courses: Core Mathematics,
                English for Academic Purposes, and Fundamentals of Accounting.
            </p>
            <br>
            <p>Applicants may apply under the Mature Entry option. Candidates must
                be at least 25 years old with a minimum of five (5) years of work
                experience. Academic qualifications, résumé, job letter, and three
                professional references are required.
            </p>
            <br>
            </div>
            <a href ="<?php $site="https://www.ucc.edu.jm/apply/"; echo $site; ?>" target="_blank"
               rel="noopener" class ="btn" role = "button"><strong>Apply now</strong> 
            </a>
    </section>
   
{{-- End the content section. --}}
@endsection
