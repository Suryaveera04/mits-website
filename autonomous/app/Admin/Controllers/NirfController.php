<?php



namespace App\Admin\Controllers;



use Encore\Admin\Controllers\AdminController;

use Encore\Admin\Form;

use Encore\Admin\Grid;

use Encore\Admin\Show;

use App\Models\Nirf;










class NirfController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Nirf';



    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new Nirf);



        $grid->column('id', __('ID'))->sortable();

        $grid->column('title', __('Title'));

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

        $show = new Show(Nirf::findOrFail($id));

        $show->field('id', __('ID'));

        $show->field('title', __('Title'));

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

             $form = new Form(new Nirf);

           
            $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Heading'));
            $form->image('banner_image', __('Banner Image'));
            
            $form->text('title', __('Title'));
            $form->ckeditor('content','Content');
              
              
             $form->divider('Contact Us');

             $form->text('cont_name', __('Name'));
             $form->text('cont_designation','Designation');
             $form->ckeditor('cont_address', __('Address'));
             $form->text('cont_phone', __('Phone'));
             $form->text('cont_email', __('Email'));
          
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/nirf/'.$form->model()->id.'/edit');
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

