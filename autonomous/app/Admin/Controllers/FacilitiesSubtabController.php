<?php



namespace App\Admin\Controllers;



use Encore\Admin\Controllers\AdminController;

use Encore\Admin\Form;

use Encore\Admin\Grid;

use Encore\Admin\Show;

use App\Models\Facilitiessubtab;

use App\Models\Facilitiestab;

use App\Models\Facilitiepdf;


class FacilitiesSubtabController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Facilities Subtab';



    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new Facilitiessubtab);



        $grid->column('id', __('ID'))->sortable();

        $grid->column('subtab', __('Title'));

        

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

        $show = new Show(Facilitiessubtab::findOrFail($id));



        $show->field('id', __('ID'));

        $show->field('subtab', __('Title'));

       


        return $show;

    }



    /**

     * Make a form builder.

     *

     * @return Form

     */

    protected function form()

    {

        $form = new Form(new Facilitiessubtab);
     
         
             $tab = Facilitiestab::all()->where('status','=','1')->pluck('name', 'id')->toArray();
            $form->select('tab','Tab')->options($tab);
            
             $form->text('subtab','Sub Tab');
           
               $form->text('title','Title');
               $form->ckeditor('content','Content');
               $form->hasMany('facilitiepdf', function (Form\NestedForm $form) {
               $form->text('pdf_title','Pdf Title');
              $form->file('pdf')->move('facilites')->removable();
              $form->text('link','Link');
              });
           
         
        return $form;

    }

}

