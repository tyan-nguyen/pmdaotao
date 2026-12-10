<?php

namespace app\modules\thuexe\controllers;

use Yii;
use app\modules\thuexe\models\LichThue;
use app\modules\thuexe\models\search\LichThueSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\filters\AccessControl;
use app\modules\thuexe\models\Xe;
use app\modules\thuexe\models\LoaiXe;
use app\modules\user\models\History;

/**
 * LichThueController implements the CRUD actions for LichThue model.
 */
class LichThueController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors() {
    		return [
    			'ghost-access'=> [
    			'class' => 'webvimark\modules\UserManagement\components\GhostAccessControl',
        		],
    			'verbs' => [
    				'class' => VerbFilter::className(),
    				'actions' => [
    					'delete' => ['POST'],
    					'huy-lich' => ['POST'],
    				],
    			],
		];
	}
	
	// Xem lịch thuê của xe
	//$id: id cua xe
	public function actionXeSchedule($id)
	{
	    $model = Xe::findOne($id);
	    return $this->render('xe_schedule', [
	        'model' => $model
	    ]);
	}
	
	// Xem lịch thuê của loại xe
	//$id: id cua loai xe
	public function actionLoaiXeSchedule($id)
	{
	    $model = LoaiXe::findOne($id);
	    return $this->render('loai_xe_schedule', [
	        'model' => $model
	    ]);
	}
	
	// Xem lịch thuê của loại xe
	//$id: id cua loai xe
	public function actionLoaiXeScheduleByColumns($id)
	{
	    $this->layout = '/mainFullTrial';
	    $model = LoaiXe::findOne($id);
	    return $this->render('loai_xe_schedule_by_columns', [
	        'model' => $model
	    ]);
	}

    /**
     * Lists all LichThue models.
     * @return mixed
     */
    public function actionIndex()
    {    
        $searchModel = new LichThueSearch();
  		if(isset($_POST['search']) && $_POST['search'] != null){
            $dataProvider = $searchModel->search(Yii::$app->request->post(), $_POST['search']);
        } else if ($searchModel->load(Yii::$app->request->post())) {
            $searchModel = new LichThueSearch(); // "reset"
            $dataProvider = $searchModel->search(Yii::$app->request->post());
        } else {
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        }    
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    /**
     * Lists all LichThue models.
     * @return mixed
     */
    public function actionIndexPublic()
    {
        $searchModel = new LichThueSearch();
        if(isset($_POST['search']) && $_POST['search'] != null){
            $dataProvider = $searchModel->searchPublic(Yii::$app->request->post(), $_POST['search']);
        } else if ($searchModel->load(Yii::$app->request->post())) {
            $searchModel = new LichThueSearch(); // "reset"
            $dataProvider = $searchModel->searchPublic(Yii::$app->request->post());
        } else {
            $dataProvider = $searchModel->searchPublic(Yii::$app->request->queryParams);
        }
        return $this->render('index_public', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    /**
     * Displays history for a single LichThue model.
     * @param integer $id
     * @return mixed
     */
    public function actionHistory($id){
        $request = Yii::$app->request;
        if($request->isAjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                    'title'=> "Lịch sử",
                    'content'=>$this->renderAjax('history', [
                        'model' => $this->findModel($id),
                    ]),
                    'footer'=> Html::button('Đóng lại',['class'=>'btn btn-default pull-left','data-bs-dismiss'=>"modal"])
        
                ];    
        }
    }


    /**
     * Displays a single LichThue model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {   
        $request = Yii::$app->request;
        if($request->isAjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                    'title'=> "Lịch thuê xe",
                    'content'=>$this->renderAjax('view', [
                        'model' => $this->findModel($id),
                    ]),
                    'footer'=> Html::button('Đóng lại',['class'=>'btn btn-default pull-left','data-bs-dismiss'=>"modal"]).
                            Html::a('Sửa',['update','id'=>$id],['class'=>'btn btn-primary','role'=>'modal-remote'])
                ];    
        }else{
            return $this->render('view', [
                'model' => $this->findModel($id),
            ]);
        }
    }
    
    /**
     * Displays a single LichThue model.
     * @param integer $id
     * @return mixed
     */
    public function actionViewPublic($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        
        if($request->isAjax){
            /*
             *   Process for ajax request
             */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if($request->isGet){
                return [
                    'title'=> "Lịch thuê xe " . $model->xe->ma_so,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Đóng lại',['class'=>'btn btn-default pull-left','data-bs-dismiss'=>"modal"])
                ];
            }else if($model->load($request->post()) && $model->save()){
                return [
                    'forceReload'=>'#crud-datatable-pjax',
                    'title'=> "Lịch thuê xe " . $model->xe->ma_so,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'tcontent'=>'Cập nhật thành công!',
                    'footer'=> Html::button('Đóng lại',['class'=>'btn btn-default pull-left','data-bs-dismiss'=>"modal"])
                ];
            }else{
                return [
                    'title'=> "Lịch thuê xe " . $model->xe->ma_so,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Đóng lại',['class'=>'btn btn-default pull-left','data-bs-dismiss'=>"modal"])
                ];
            }
        }else{
            /*
             *   Process for non-ajax request
             */
            if ($model->load($request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                ]);
            }
        }
    }

    /**
     * Creates a new LichThue model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($type)
    {
        if($type != 'hocvien' && $type != 'khachngoai' && $type != 'lienket'){
            throw new NotFoundHttpException('The requested page does not exist.');
        }
        $request = Yii::$app->request;
        $model = new LichThue();  
        
        if($type == 'hocvien'){
            $model->loai_giao_vien = LichThue::GV_GIAOVIEN;
            $model->loai_khach_hang = LichThue::KH_HOCVIEN;
        } else if($type == 'khachngoai'){
            $model->loai_giao_vien = LichThue::GV_GIAOVIEN;
            $model->loai_khach_hang = LichThue::KH_KHACHNGOAI;
        }else if($type == 'lienket'){
            $model->loai_giao_vien = LichThue::GV_KHACHNGOAI;
            $model->loai_khach_hang = LichThue::KH_KHACHNGOAI;
        }
        
        if($request->isAjax){
            /*
            * Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if($request->isGet){
                return [
                    'title'=> "Thêm mới Lịch thuê xe",
                    'content'=>$this->renderAjax('create', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Đóng lại',['class'=>'btn btn-default pull-left','data-bs-dismiss'=>"modal"]).
                                Html::button('Lưu lại',['class'=>'btn btn-primary','type'=>"submit"])
        
                ];         
            }else if($model->load($request->post()) && $model->save()){
                return [
                    'forceReload'=>'#crud-datatable-pjax',
                    'title'=> "Lịch thuê xe " . $model->xe->bien_so_xe,
                    'tcontent'=>'Thêm mới thành công!',
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Đóng lại',['class'=>'btn btn-default pull-left','data-bs-dismiss'=>"modal"]).
                    Html::button('Lưu lại',['class'=>'btn btn-primary','type'=>"submit"])
        
                ];         
            }else{           
                return [
                    'title'=> "Thêm mới Lịch thuê xe",
                    'content'=>$this->renderAjax('create', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Đóng lại',['class'=>'btn btn-default pull-left','data-bs-dismiss'=>"modal"]).
                                Html::button('Lưu lại',['class'=>'btn btn-primary','type'=>"submit"])
        
                ];         
            }
        }else{
            /*
            *   Process for non-ajax request
            */
            if ($model->load($request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                ]);
            }
        }
       
    }

    /**
     * Updates an existing LichThue model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);       

        if($request->isAjax){
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if($request->isGet){
                return [
                    'title'=> "Lịch thuê xe " . $model->xe->bien_so_xe,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Đóng lại',['class'=>'btn btn-default pull-left','data-bs-dismiss'=>"modal"]).
                                Html::button('Lưu lại',['class'=>'btn btn-primary','type'=>"submit"])
                ];         
            }else if($model->load($request->post()) && $model->save()){
                return [
                    'forceReload'=>'#crud-datatable-pjax',
                    'title'=> "Lịch thuê xe " . $model->xe->bien_so_xe,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'tcontent'=>'Cập nhật thành công!',
                    'footer'=> Html::button('Đóng lại',['class'=>'btn btn-default pull-left','data-bs-dismiss'=>"modal"]).
                    Html::button('Lưu lại',['class'=>'btn btn-primary','type'=>"submit"])
                ];    
            }else{
                 return [
                    'title'=> "Lịch thuê xe " . $model->xe->bien_so_xe,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Đóng lại',['class'=>'btn btn-default pull-left','data-bs-dismiss'=>"modal"]).
                                Html::button('Lưu lại',['class'=>'btn btn-primary','type'=>"submit"])
                ];        
            }
        }else{
            /*
            *   Process for non-ajax request
            */
            if ($model->load($request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                ]);
            }
        }
    }

    /**
     * Hủy lịch thuê xe (chuyển sang trạng thái HUYLICH).
     * Chỉ cho phép hủy khi tổng giá trị thu tiền (thu + chi) bằng 0.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionHuyLich($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($model->trang_thai === LichThue::TT_HUYLICH) {
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'title' => 'Thông báo',
                    'content' => '<div class="alert alert-warning mb-0"><i class="fa fa-info-circle me-1"></i>Lịch thuê này đã ở trạng thái <strong>Hủy lịch</strong> trước đó.</div>',
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']),
                ];
            }
            Yii::$app->session->setFlash('warning', 'Lịch thuê này đã ở trạng thái Hủy lịch trước đó.');
            return $this->redirect(['index']);
        }

        $tongThu = (float)($model->tienDaNopDuong ?? 0);
        $tongChi = (float)($model->tienDaNopAm ?? 0);
        $tongThuChi = $model->getTongThuChi();

        if (abs($tongThuChi) >= 0.0001) {
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                $content = '<div class="alert alert-danger mb-0">'
                    . '<h6 class="fw-bold mb-2"><i class="fa fa-exclamation-triangle me-1"></i>Không thể hủy lịch thuê do tổng giá trị thu tiền (thu, chi) khác 0!</h6>'
                    . '<p class="mb-2">Chỉ được phép hủy lịch khi tổng thu/chi thực tế bằng <strong>0 đ</strong>. Vui lòng lập phiếu chi hoàn tiền (hoặc kiểm tra lại thu chi) trước khi thực hiện hủy lịch.</p>'
                    . '<ul class="mb-0 ps-3">'
                    . '<li><strong>Tổng tiền đã thu:</strong> ' . number_format($tongThu, 0, ',', '.') . ' đ</li>'
                    . '<li><strong>Tổng tiền đã chi (hoàn):</strong> ' . number_format(abs($tongChi), 0, ',', '.') . ' đ</li>'
                    . '<li><strong>Tổng thu/chi còn lại:</strong> <span class="badge bg-danger">' . number_format($tongThuChi, 0, ',', '.') . ' đ</span></li>'
                    . '</ul>'
                    . '</div>';

                return [
                    'title' => 'Không thể hủy lịch thuê',
                    'content' => $content,
                    'footer' => Html::button('Đóng lại', ['class' => 'btn btn-default pull-left', 'data-bs-dismiss' => 'modal']) .
                        Html::a('<i class="fa fa-folder-open me-1"></i>Xem chi tiết / Thu chi', ['/thuexe/lich-thue/update', 'id' => $model->id], [
                            'class' => 'btn btn-primary',
                            'role' => 'modal-remote',
                        ]),
                ];
            }
            Yii::$app->session->setFlash('error', 'Không thể hủy lịch thuê do tổng giá trị thu/chi còn lại là ' . number_format($tongThuChi, 0, ',', '.') . ' đ (phải bằng 0).');
            return $this->redirect(['index']);
        }

        $oldAttributes = $model->getAttributes();
        $model->trang_thai = LichThue::TT_HUYLICH;
        $model->updateAttributes(['trang_thai']);
        History::addHistoryLichThue(LichThue::MODEL_ID, $oldAttributes, $model, false);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'forceClose' => true,
                'forceReload' => '#crud-datatable-pjax',
                'tcontent' => 'Hủy lịch thuê thành công!',
            ];
        }

        Yii::$app->session->setFlash('success', 'Hủy lịch thuê thành công!');
        return $this->redirect(['index']);
    }

    /**
     * Delete an existing LichThue model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $this->findModel($id)->delete();

        if($request->isAjax){
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['forceClose'=>true,'forceReload'=>'#crud-datatable-pjax'];
        }else{
            /*
            *   Process for non-ajax request
            */
            return $this->redirect(['index']);
        }
    }

     /**
     * Delete multiple existing LichThue model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionBulkdelete()
    {        
        $request = Yii::$app->request;
        $pks = explode(',', $request->post( 'pks' )); // Array or selected records primary keys
        $delOk = true;
        $fList = array();
        foreach ( $pks as $pk ) {
            $model = $this->findModel($pk);
            try{
            	$model->delete();
            }catch(\Exception $e) {
            	$delOk = false;
            	$fList[] = $model->id;
            }
        }

        if($request->isAjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['forceClose'=>true,'forceReload'=>'#crud-datatable-pjax',
            			'tcontent'=>$delOk==true?'Xóa thành công!':('Không thể xóa:'.implode('</br>', $fList)),
            ];
        }else{
            return $this->redirect(['index']);
        }
       
    }

    /**
     * Finds the LichThue model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return LichThue the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = LichThue::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
