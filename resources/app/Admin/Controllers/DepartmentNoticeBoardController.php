<?php



namespace App\Admin\Controllers;



use Encore\Admin\Controllers\AdminController;

use Encore\Admin\Form;

use Encore\Admin\Grid;

use Encore\Admin\Show;

use App\Models\Departmentenoticeboard;
use App\Models\Department;




class DepartmentNoticeBoardController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Departmentenoticeboard';



    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new Departmentenoticeboard);



        $grid->column('id', __('ID'))->sortable();

        $grid->column('entcTitle', __('Title'));

        $grid->column('departmentId', __('Deparment'))->select(Department::pluck('mainTitle','id')->toArray());
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

           $grid->filter(function($filter)
           {
              $filter->disableIdFilter();
             $filter->equal('departmentId', __('Deparment Selected'))->select(Department::pluck('mainTitle','id')->toArray());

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

        $show = new Show(Departmentenoticeboard::findOrFail($id));



        $show->field('id', __('ID'));

        $show->field('entcTitle', __('Title'));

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

        $form = new Form(new Departmentenoticeboard);

            $form->divider('E-Notice Board');
            $department_options = Department::all()->pluck('mainTitle', 'id')->toArray();
            $form->select('departmentId','Department')->options($department_options)->creationRules('required');
            $form->text('entcTitle', 'Title')->default('E-Notice Board');
            $form->text('entcNoticeTitle', 'Notice Title');
            $form->ckeditor('entcContent', __('Notice Content'));
            $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

        return $form;

    }

}

