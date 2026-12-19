@extends('layouts.app2')
@section('content')

    <div class="mba-page">
        <div class="inner-banner">
            <img src="images/inner-banner.jpg" alt="">
            <h1>Call For Papers</h1>
        </div>
        <section class="py-4">
            <div class="container">
                <div class="d-flex justify-content-between">
                    <div class="heading">Guidelines For Authors</div>
                    <div class="">
                        <div class="sub-subtabs pb-2 pt-0 mb-0">
                            <ul class="nav nav-tabs d-flex flex-start blue-btn" id="sub-tabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="guidelines-tab" data-bs-toggle="tab"
                                        data-bs-target="#tab1" type="button" role="tab">
                                        Guidelines For Authors
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="themes-tab" data-bs-toggle="tab" data-bs-target="#tab2"
                                        type="button" role="tab">
                                        Themes of Interest
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="template-tab" data-bs-toggle="tab" data-bs-target="#tab3"
                                        type="button" role="tab">
                                        MIJBR- Template
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Tab content wrapper -->
                <div class="tab-content mt-3">

                    <!-- Tab 1 -->
                    <!-- <div class="tab-pane fade show active" id="tab1" role="tabpanel"></div> -->
                    <div class="subscription-sec sub-tab-content active" id="tab1">
                        <div class="subheading mb-3">Structure of Article and Author Guidelines</div>
                        <p><strong>1. Abstract</strong><br>
                            The abstract should state briefly the purpose of the research, the principle results and main
                            conclusion maximum 250 words. References should be avoided in abstract.</p>
                        <p><strong>2. Main Body</strong><br>
                            Avoid using footnote in your paper. Please change footnote to Note 1. Note 2. etc. and explain
                            the note after the text. It&rsquo;s preferred 8-10 pages for the length of the article.</p>
                        <p><strong>3. Tables</strong><br>
                            Present tables at the end of the article. Number tables in accordance with their appearance in
                            the text. Place the caption of the table above table. Place explanatory matters below the table.
                            Avoid vertical rules.</p>
                        <p><strong>4. Figures</strong><br>
                            Present figures, at the end of the article. Number figures in accordance with their appearance
                            in the text. Use excel format for diagrams. Place the caption of figures and diagrams below
                            them.</p>
                        <p><strong>5. References</strong><br>
                            Arrange references alphabetically at the end of the article.</p>
                        <p><strong>6. Citation in Text</strong><br>
                            Books and journal articles should be referred by the authors name and year of publication e.g.
                            Wadley. S. and Derr,B., (2000). For more than 2 authors, use following structure: (Wadley. S. et
                            al., 2000). For more than 2 references, use following structure: (Wadley. S. et al., 2000; Ward,
                            2004; Jackson, 2008). A full reference list should be <br />referred at the end of the article
                            as following structure:</p>
                        <p>a). Journal: Kasimu Al Mohammed (2008). Comparative Study of 3 Management Methods. International
                            Journal of Indian Management, 36 ( 4 ), pp. 83-89.</p>
                        <p>b). Book: Sauer,C., Gemino,A and Riech, B.H. (2010). Applied Management Models, chapter (2),
                            Vol.: 2, 2nd ed. London: Mcgraw Hill Publishing House, pp.75-78.</p>
                        <p>c). Website Documents: Julius, J. S. A. (2006). Business Solutions. Available:
                            http:/www.hoovers.com/hooversdirectoies/ companiesaz-1.htm (March 8, 2009).</p>
                        <p>d). Theses and Dissertations: Ramana, A.V, &ldquo;Employee Morale and Job Satisfaction in select
                            Commercial Banks&rdquo;, Ph.D. dissertation, University of Hyderabad, 2006, pp. 25-30.</p>
                        <p><strong>7. Instructions for Author: Types of Article</strong><br>
                            Books and journal articles should be referred by the authors name and year of publication e.g.
                            Wadley. S. and Derr,B., (2000). For more than 2 authors, use following structure: (Wadley. S. et
                            al., 2000). For more than 2 references, use following structure: (Wadley. S. et al., 2000; Ward,
                            2004; Jackson, 2008). A full reference list should be <br />referred at the end of the article
                            as following structure:</p>
                        <p>a) Original Articles: Should contain title page, abstract, keywords, introduction, research
                            methods, results and discussion, conclusion, acknowledgement and references.The length of the
                            text should be limited to 8-10 pages including the references.</p>
                        <p>b) Review Articles: Should be requested by the editor, but MIJBR will also accept submitted
                            reviews. The authors of review articles are invited to contact the Editorial Office before
                            preparing a review article. Both solicited and unsolicited review articles are subjected to
                            editorial review such as the original papers.</p>
                        <p>c) Case Study: It is included all of the reports about the special issues and new procedure in
                            some limited cases with good results but not confirmed yet internationally as a global choice.
                            It should be not exceed more than 2000 words.</p>
                        <p><strong>8) Structure of Articles:</strong><br>
                        <p>a) Title Page: Should contain title which should include the study design, author(s) information
                            such as the first name, last name, highest academic degree and affiliation.The length of the
                            text should be limited to 8-10 pages including the references.</p>
                        <p>b) Abstract: Should contain background, research methods, results and conclusion sections
                            separately. The objective of study, findings (including its statistical significance) and the
                            conclusion made on the basis of the findings should be clearly presented.</p>
                        <p>c) Introduction: This should summarize the purpose and the rationale for the study. It should
                            neither review the subject extensively nor should it have data or conclusions of the study.</p>
                        <p>d) Research Method: This should include exact method or observation or experiment. Mathematical
                            and Statistical methods must be mentioned and specify any generalcomputer package used.</p>
                        <p>e) Results and Discussion: Results must be presented in the form of text, tables and
                            illustrations. The contents of the tables should not be all repeated in the text. Instead,a
                            reference to the table number may be given. Long articles may need sub-headings within some
                            sections to clarify their contents.</p>
                        <p>Discussion should emphasize the present findings and the variations or similarities with other
                            work done in the field by other researchers. The detailed data should not berepeated discussion
                            again. Emphasize the new and important aspects of the study. It must be mentioned whether the
                            hypothesis mentioned in the article is true, false orno conclusions can be derived.</p>
                        <p><strong>9. Conclusion:</strong><br>
                            Conclusion is a chance to have the last word on the subject. The conclusion allows having the
                            final say on the issues have risen by a researcher, to summarize our thoughts, to demonstrate
                            the importance of ideas, and to propel reader to a new view of the subject. It is also an
                            opportunity to make a good final impression and to end on a positive note. In conclusion
                            represent something important to readers, and can be used for some, or all of the following
                            tasks:</p>
                        <div class="program-list">
                            <ul>
                                <li>Emphasizing the purpose and importance of article</li>
                                <li>Explaining the significance or consequences of findings</li>
                                <li>Indicating the wider applications of the method developed in article</li>
                            </ul>
                        </div>

                    </div>

                    <!-- Tab 2 -->
                    <div class="sub-tab-content" id="tab2">
                        <div class="subheading mb-3">Topics of interest for submission of papers are not limited to the
                            following themes:</div>
                        <div class="program-list">
                            <ul>
                                <li>Empirical, conceptual, research-in-progress and case studies are invited in the
                                    following sub theme.</li>
                                <li>Corporate Governance</li>
                                <li>Stakeholder Issues</li>
                                <li>Balance ScorecardActivity Based Costing</li>
                                <li>Global Financial Crisis</li>
                                <li>Sales Management</li>
                                <li>Market Share Analysis</li>
                                <li>Marketing matrix</li>
                                <li>Agricultural &amp; Rural Marketing</li>
                                <li>Sports marketing</li>
                                <li>Social &amp; Ecological Accounting and Valuations &amp; other issues</li>
                                <li>Managing Talent</li>
                                <li>Emotions at Work</li>
                                <li>Cross Cultural Issues</li>
                                <li>Competency Management</li>
                                <li>Knowledge Management</li>
                                <li>Learning Organizations</li>
                                <li>Spirituality in the Workplace</li>
                                <li>Ethics in Life and Work</li>
                                <li>Employee Involvement and Organizational Culture</li>
                                <li>Service Quality and Innovation</li>
                                <li>TQM and other emerging issues</li>
                                <li>Waste Management</li>
                                <li>Quality Management</li>
                                <li>Productivity Management</li>
                                <li>Green Marketing</li>
                                <li>Green IT</li>
                                <li>Corporate Social Responsibility</li>
                                <li>Green Supply Chain</li>
                                <li>Business Ethics</li>
                                <li>Six Sigma and Business Excellence</li>
                                <li>Sustainability and Green Manufacturing</li>
                                <li>Continuous Improvement Practices (Kaizen)</li>
                                <li>Inclusive Growth and Development</li>
                                <li>Energy and Environment Management and other issues</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Tab 3 -->
                    <div class="sub-tab-content" id="tab3">
                        <div class="mijbir-template-sec">
                            <div class="mijbir text-center">
                                <div class="subheading text-white mb-3">Paper Template can be</div>
                                <a href="#"> downloaded here.</a>
                            </div>
        </section>
    </div>
@endsection