<?php



namespace App\Admin\Controllers;



use Encore\Admin\Controllers\AdminController;

use Encore\Admin\Form;

use Encore\Admin\Grid;

use Encore\Admin\Show;

use App\Models\Scholarshippdf;










class ScholarshipPdfController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Scholarshippdf';



    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new Scholarshippdf);



        $grid->column('id', __('ID'))->sortable();

        $grid->column('title', __('Title'));

        $grid->column('created_at', __('Created at'));

        $grid->column('updated_at', __('Updated at'));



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

        $show = new Show(Scholarshippdf::findOrFail($id));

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

             $form = new Form(new ScholarshipPdf);

             $form->text('title','Title');
             $form->select('category','Category')->options([1 => 'Beneficiaries', 0 => 'progression']);
             $form->file('pdfFile','Pdf')->move('scholarship')->removable();
              
           $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

          
        
            
        return $form;

    }

}

