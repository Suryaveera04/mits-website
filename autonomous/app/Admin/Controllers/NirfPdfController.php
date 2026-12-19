<?php



namespace App\Admin\Controllers;



use Encore\Admin\Controllers\AdminController;

use Encore\Admin\Form;

use Encore\Admin\Grid;

use Encore\Admin\Show;

use App\Models\Nirfpdf;
use App\Models\Nirfyear;


class NirfPdfController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Nirfpdf';



    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new Nirfpdf);



        $grid->column('id', __('ID'))->sortable();
       $grid->column('nirfyear', __('Year'));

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

        $show = new Show(Nirfpdf::findOrFail($id));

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

             $form = new Form(new Nirfpdf);

            $nirfyear = Nirfyear::all()->where('status','=','1')->pluck('title', 'id')->toArray();
            $form->select('nirfyear','Year')->options($nirfyear);

             $form->text('title','Title');
             
           
              $form->file('pdfFile','Pdf')->move('scholarship')->removable();
              
           $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

          
        
            
        return $form;

    }

}

