<?php



namespace App\Admin\Controllers;



use Encore\Admin\Controllers\AdminController;

use Encore\Admin\Form;

use Encore\Admin\Grid;

use Encore\Admin\Show;

use App\Models\Obe;



class ObeController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Obe';



    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new Obe);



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

        $show = new Show(Obe::findOrFail($id));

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

             $form = new Form(new Obe);

             $form->text('banner_heading','Banner heading');
             
                $form->file('banner_image','Banner image')->move('obe')->removable();
                
                $form->text('titleone','Title One');
                 $form->ckeditor('contentone','Content One');
                  $form->text('titletwo','Title Two');
                 $form->ckeditor('contenttwo','Content Two');
                  $form->text('titlethree','Title Three');
                 $form->ckeditor('contentthree','Content Three');
              
            
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/obe/'.$form->model()->id.'/edit');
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

