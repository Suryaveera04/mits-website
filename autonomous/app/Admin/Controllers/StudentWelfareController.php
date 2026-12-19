<?php



namespace App\Admin\Controllers;



use Encore\Admin\Controllers\AdminController;

use Encore\Admin\Form;

use Encore\Admin\Grid;

use Encore\Admin\Show;

use App\Models\Studentwelfare;


use App\Models\Upcomingevent;







class StudentWelfareController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Student Welfare';



    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new Studentwelfare);



        $grid->column('id', __('ID'))->sortable();

        $grid->column('heading', __('Title'));

        $grid->column('created_at', __('Created at'));

        $grid->column('updated_at', __('Updated at'));

$grid->disableCreateButton();

        $grid->actions(function ($actions) {
            $actions->disableDelete();
        });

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

        $show = new Show(Studentwelfare::findOrFail($id));



        $show->field('id', __('ID'));

        $show->field('heading', __('Title'));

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

        $form = new Form(new Studentwelfare);

          $form->text('banner_heading', ' Banner Heading');
           $form->image('banner_image', ' Banner Image')->move('swc')->removable();

        $form->tab('About', function ($form) {

            
            
            $form->divider('About Us');

            $form->text('abtUsTitleOne', 'Title One')->default('About Us');

            $form->ckeditor('abtContentOne', __('Content One'));
            
             $form->text('abtUsTitleTwo', 'Title Two')->default('About Us');

            $form->ckeditor('abtContentTwo', __('Content Two'));
            
        })
           
         ->tab('Sidebar Section', function ($form) {

            $form->divider('Contact Details One');

            $form->text('cnt_name', 'Name');
            $form->text('cnt_designation', 'Designation');
             $form->ckeditor('cnt_address', 'Address');
              $form->text('cnt_phone', 'Phone');
            $form->text('cnt_email', 'E Mail');
            
             $form->divider('Contact Details Two');

            $form->text('cnt_nametwo', 'Name');
            $form->text('cnt_designationtwo', 'Designation');
             $form->ckeditor('cnt_addresstwo', 'Address');
              $form->text('cnt_phonetwo', 'Phone');
            $form->text('cnt_emailtwo', 'E Mail');
            
             $form->divider('Contact Details Three');

            $form->text('cnt_namethree', 'Name');
            $form->text('cnt_designationthree', 'Designation');
             $form->ckeditor('cnt_addressthree', 'Address');
              $form->text('cnt_phonethree', 'Phone');
            $form->text('cnt_emailthree', 'E Mail');
            
             $form->divider('Contact Details Four');

            $form->text('cnt_namefour', 'Name');
            $form->text('cnt_designationfour', 'Designation');
             $form->ckeditor('cnt_addressfour', 'Address');
              $form->text('cnt_phonefour', 'Phone');
            $form->text('cnt_emailfour', 'E Mail');

           $form->divider('Events');
            
          $event_options = Upcomingevent::where('status','=','1')->pluck('title', 'id');
            $form->multipleSelect('events','Event')->options($event_options); 
        })
         ->tab('Event', function ($form) {

            
          

            $form->ckeditor('eventswc', __('Content'));
            

          
         
        });
            
             $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/studentwelfarer/'.$form->model()->id.'/edit');
        });

        $form->tools(function (Form\Tools $tools) {
            $tools->disableDelete();
            $tools->disableList();
        });

        $form->disableCreatingCheck(true);
        $form->disableEditingCheck(true);
        $form->disableViewCheck(true);
        $form->disableReset();
            
        return $form;

    }

}

