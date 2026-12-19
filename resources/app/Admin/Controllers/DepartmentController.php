<?php



namespace App\Admin\Controllers;



use Encore\Admin\Controllers\AdminController;

use Encore\Admin\Form;

use Encore\Admin\Grid;

use Encore\Admin\Show;

use App\Models\Department;

use App\Models\Course;

use App\Models\Upcomingevent;

use App\Models\Facultyachievement;

use App\Models\Studentachievement;

use App\Models\Publication;

use App\Models\Survey;

use App\Models\Menteementor;

use App\Models\Courseattainment;

use App\Models\Classtimetable;

use App\Models\Coursestructure;



class DepartmentController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Departments';



    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new Department);



        $grid->column('id', __('ID'))->sortable();
       $grid->column('order', __('Order'))->editable();
        $grid->column('mainTitle', __('Title'));

        // $grid->column('created_at', __('Created at'));

        // $grid->column('updated_at', __('Updated at'));



        return $grid;

    }



    /**

     * Make a show builder.

     *

     * @param mixed   $id

     * @return Show

     */

    protected function detail($id)

    {

        $show = new Show(Department::findOrFail($id));



        $show->field('id', __('ID'));

        $show->field('mainTitle', __('Title'));

        $show->field('created_at', __('Created at'));

        $show->field('updated_at', __('Updated at'));



        return $show;

    }



    /**

     * Make a form builder.

     *

     * @return Form

     */

    protected function form()

    {

        $form = new Form(new Department);

          
           $form->text('mainTitle', 'Department Main Title');
            $form->image('banner_image','Banner Image')->move('departments')->removable();
             $form->image('icone','Department Icone')->move('departments')->removable();
              $form->number('order','Order');
              $form->tab('About', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
            
            $form->switch('showTabOne', __('Show This Tab?'))->states($states);
            $form->divider('About Us');
            $form->text('abtUsTitle', 'Title')->default('Anout Us');
            $form->ckeditor('abtContent', __('Content'));
            $form->divider('Two Column Section');
            $form->image('box_icon_one','Icon One')->move('departments')->removable();
            $form->text('box_title_one','Title One');
            $form->ckeditor('box_content_one','Content One');
            $form->image('box_icon_two','Icon Two')->move('departments')->removable();
            $form->text('box_title_two','Title Two');
            $form->ckeditor('box_content_two','Content Two');
            $form->divider('Career Prospects');
            $form->text('crrTitle', 'Title')->default('Career Prospects');
            $form->ckeditor('crrContent', __('Content'));
            $form->image('crrRightImage','Right Side Image')->move('departments')->removable();

            // $form->divider('E-Notice Board');

            // $form->text('entcTitle', 'Title')->default('E-Notice Board');

            // $form->text('entcNoticeTitle', 'Notice Title');

            // $form->ckeditor('entcContent', __('Notice Content'));

            $form->divider('Courses');
            $form->text('crsTitle', 'Title')->default('Courses');
            $form->text('crsViewAllCoursesLink', 'View All Courses Link');            
            $galleryTab_options = Course::all()->where('status','=','1')->pluck('heading', 'id')->toArray();
            $form->multipleSelect('crsCourses','Courses')->options($galleryTab_options);
            $form->divider('Contact Us');
            $form->text('cntusTitle', 'Title')->default('Contact Us');
            $form->text('cntusheading', 'Name')->default('Dr. R. Kalpana');
            $form->text('cntusdesign', 'Designation')->default('Head of the Department - CSE');
            $form->ckeditor('cntusAddress', 'Address');
            $form->text('cntusPhone', 'Phone');
            $form->text('cntusEmail', 'Email');
        })->tab('Under Graduate', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
            //$form->switch('showTabTwo', __('Show This Tab?'))->states($states);
            $form->text('ugMainTitle', 'Title')->default('Under <span>Graduate</span>');
        })->tab('Post Graduate', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
           // $form->switch('showTabThree', __('Show This Tab?'))->states($states);
            $form->text('pgMainTitle', 'Title')->default('Post <span>Graduate</span>');
        })->tab('Faculty', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
           // $form->switch('showTabFour', __('Show This Tab?'))->states($states);
            $form->text('fcltyMainTitle', 'Title')->default('Faculty');
            $form->ckeditor('fcltyContent', __('Content'));
        })->tab('Consultancy', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
           // $form->switch('showTabFive', __('Show This Tab?'))->states($states);
            $form->text('cnltyMainTitle', 'Title')->default('Consultancy');
            $form->ckeditor('cnltyContent', __('Content'));
        })->tab('Lab', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
            //$form->switch('showTabSix', __('Show This Tab?'))->states($states);
            $form->file('labPDF','Lab PDF')->move('departments')->removable();
        })
        //->tab('Events', function ($form) {

        //     $states = [
        //         'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
        //         'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
        //     ];
            
        //     // $form->switch('showTabSeven', __('Show This Tab?'))->states($states);

        //     $form->text('evtMainTitle', 'Title')->default('Events');
        //       $form->ckeditor('eventcontent', 'Content');
        //     // $upcomingevent = Upcomingevent::all()->where('status','=','1')->pluck('title', 'id')->toArray();
        //     // $form->multipleSelect('evtEvents','Events')->options($upcomingevent);

        // })
         ->tab('Achievements', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
            //$form->switch('showTabEight', __('Show This Tab?'))->states($states);

            $form->text('achvFacultyAchiv', 'Faculty Achievement Title')->default('Faculty <span>Achievements</span>');

            /* $galleryTab_options = Facultyachievement::all()->where('status','=','1')->pluck('heading', 'id')->toArray();
            $form->multipleSelect('achvFacultyAchivList','Faculty Achievements')->options($galleryTab_options); */

            $form->text('achvStudentAchiv', 'Student Achievement Title')->default('Student <span>Achievements</span>');

            /* $galleryTab_options = Studentachievement::all()->where('status','=','1')->pluck('heading', 'id')->toArray();
            $form->multipleSelect('achvStudentAchivList','Student Achievements')->options($galleryTab_options); */


        })->tab('Publications', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
            //$form->switch('showTabNine', __('Show This Tab?'))->states($states);
            $form->text('pubMainTitle', 'Title')->default('Publications');
            /* $galleryTab_options = Publication::all()->where('status','=','1')->pluck('heading', 'id')->toArray();
            $form->multipleSelect('pubList','Publications List')->options($galleryTab_options); */
        })->tab('Survey', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
            //$form->switch('showTabTen', __('Show This Tab?'))->states($states);
            $form->text('srvMainTitle', 'Title')->default('Survey');
            /* $galleryTab_options = Survey::all()->where('status','=','1')->pluck('heading', 'id')->toArray();
            $form->multipleSelect('srvList','Surveys List')->options($galleryTab_options); */
        })->tab('Mentor & Mentee', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
            //$form->switch('showTabEleven', __('Show This Tab?'))->states($states);
            $form->text('mmMainTitle', 'Title')->default('Mentor & Mentee');
            /* $galleryTab_options = Menteementor::all()->where('status','=','1')->pluck('heading', 'id')->toArray();
            $form->multipleSelect('mmList','Mentor & Mentee List')->options($galleryTab_options); */
        })->tab('BOS', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
            //$form->switch('showTabTwelve', __('Show This Tab?'))->states($states);
            $form->text('bosMainTitle', 'Title');
        })->tab('Course Attainment', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
            //$form->switch('showTabThirteen', __('Show This Tab?'))->states($states);
            $form->text('caMainTitle', 'Title')->default('Course Attainment');
            /*$galleryTab_options = Courseattainment::all()->where('status','=','1')->pluck('heading', 'id')->toArray();
            $form->multipleSelect('caList','Course Attainment List')->options($galleryTab_options); */
        })->tab('Downloads', function ($form) {
            $states = [
                'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
                'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
            ];
           // $form->switch('showTabFourteen', __('Show This Tab?'))->states($states);
            //   $form->table('downMainTitle', ' Add pdf', function ($table) {
            //     $table->text('title');
            //   $table->file('pdf');
            //  });
            $form->ckeditor('downloadcontent', 'Content');
             //$form->text('downMainTitle', 'Title');
            //$form->text('downMainTitleTwo', 'Title Two');
        });

        return $form;

    }

}

