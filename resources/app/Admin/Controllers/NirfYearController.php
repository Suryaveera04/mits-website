<?php



namespace App\Admin\Controllers;



use Encore\Admin\Controllers\AdminController;

use Encore\Admin\Form;

use Encore\Admin\Grid;

use Encore\Admin\Show;

use App\Models\Nirfyear;



class NirfYearController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Nirfyear';



    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new Nirfyear);



        $grid->column('id', __('ID'))->sortable();

        $grid->column('title', __('Title'));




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

        $show = new Show(Nirfyear::findOrFail($id));

        $show->field('id', __('ID'));

        $show->field('title', __('Title'));

       



        return $show;

    }



    /**

     * Make a form builder.

     *

     * @return Form

     */

    protected function form()

    {

             $form = new Form(new Nirfyear);

             $form->text('title','Year');
             
           $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

          
        
            
        return $form;

    }

}

