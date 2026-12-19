<?php



namespace App\Admin\Controllers;



use Encore\Admin\Controllers\AdminController;

use Encore\Admin\Form;

use Encore\Admin\Grid;

use Encore\Admin\Show;


use App\Models\Upcomingevent;


class TeqipController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Teqip';



    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new Teqip);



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

        $show = new Show(Teqip::findOrFail($id));



        $show->field('id', __('ID'));

        $show->field('heading', __('Title'));

        $show->field('created_at', __('Created at'));

        $show->field('updated_at', __('Updated at'));

         $show->panel()->tools(function ($tools) {
            $tools->disableList();
            $tools->disableDelete();
        });

        return $show;

    }



    /**

     * Make a form builder.

     *

     * @return Form

     */

    protected function form()

    {

        $form = new Form(new Teqip);
      $form->text('banner_heading', 'Banner Heading');
           $form->image('banner_image','Banner Image')->move('departments')->removable();
          


        $form->tab('Home', function ($form) {

            
             $form->text('home_title','Title');

           $form->ckeditor('home_content','Content');
        
        })
        ->tab('Fund', function ($form) {

            
           $form->ckeditor('fund_content','Content');
        
        })
      ->tab('FDP', function ($form) {

            
           $form->ckeditor('fdp_content','Content');
        
        })
         ->tab('Contact', function ($form) {

            
            $form->text('cnt_name', 'Name');
            $form->text('cnt_designation', 'Designation');
              $form->ckeditor('cnt_address', 'Address');
             $form->text('cnt_phone', 'Phone');
            $form->text('cnt_email', 'E Mail');
            
        
        }) ->tab('Event', function ($form) {

            
           
              $upcomingevent = Upcomingevent::all()->where('status','=','1')->pluck('title', 'id')->toArray();
            $form->multipleSelect('tqEvents','Events')->options($upcomingevent);

        
        });
        

          $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/teqip/'.$form->model()->id.'/edit');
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

