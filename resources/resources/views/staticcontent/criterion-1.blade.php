 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Criterion 1</h1>
    </div>
    <div class="career-sec">
        <div class="container">
            <div class="faculty-table">
                <table>
                    <tr>
                      <th>Metric ID</th>
                      <th>DVV Clarifications</th>
                      <th>Download PDF</th>
                    </tr>
                    <tr>
                      <td>1.3.2</td>
                      <td>Number of value-added courses for imparting transferable and life skills offered during last five years</td>
                      <td><a href="pdf/naac/C1-DVV-1.3.3.pdf" target="_blank">Download</a></td>
                    </tr>
                    <tr>
                      <td>1.3.3</td>
                      <td>Average Percentage of students enrolled in the courses under 1.3.2 above.</td>
                      <td><a href="pdf/naac/C1-DVV-1.3.3.pdf" target="_blank">Download</a></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

@endsection 
