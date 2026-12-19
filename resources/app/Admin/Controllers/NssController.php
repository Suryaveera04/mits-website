<?php



namespace App\Admin\Controllers;



use Encore\Admin\Controllers\AdminController;

use Encore\Admin\Form;

use Encore\Admin\Grid;

use Encore\Admin\Show;

use App\Models\Nss;

use App\Models\Cellevent;

class NssController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Nss';



    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new Nss);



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

        $show = new Show(Nss::findOrFail($id));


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

        $form = new Form(new Nss);

          $form->text('banner_heading', ' Banner Heading');
           $form->image('banner_image', ' Banner Image')->move('paarc')->removable();

              $form->text('title', 'Title');
            $form->ckeditor('content', 'Content');
       
            $form->divider('Event');
            $form->ckeditor('event', 'Event');
            // $upcomingevent = Cellevent::all()->where('status','=','1')->pluck('title', 'id')->toArray();
            // $form->multipleSelect('evtEvents','Events')->options($upcomingevent);
           $form->divider('Contact Details One');
            $form->text('cnt_name', 'Name');
            $form->text('cnt_designation', 'Designation');
             $form->ckeditor('cnt_address', 'Address');
              $form->text('cnt_phone', 'Phone');
            $form->text('cnt_email', 'E Mail');
           
           
         
             $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/nss/'.$form->model()->id.'/edit');
        });

        $form->tools(function (Form\Tools $tools) {
            $tools->disableDelete();
            $tools->disableList();
        });

        $form->disableCreatingCheck(true);
        $form->disableEditingCheck(true);
        $form->disableViewCheck(true);
        $form->disableReset();
      
       //$form->saving(function (Form $form) {
       //   $form->content =  htmlspecialchars($form->content);
     //  }
   //);            
        return $form;

    }

}

