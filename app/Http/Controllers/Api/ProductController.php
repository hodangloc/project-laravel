<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Api\ProductRequest;
use Intervention\Image\Laravel\Facades\Image;

class ProductController extends Controller
{
    public function index()
    {
        $product = Product::paginate(6);
        return response()->json([
            'product' => $product
        ]);
    }

    public function detail($id)
    {   
        $data = Product::findOrFail($id);
        return response()->json([
            'data' => $data 
        ]);
    }

    public function store(ProductRequest $request)
    {
        $product = $request->all();
        $product['id_user'] = $request->id_user;
        $product['id_category'] = $request->category;
        $product['id_brand'] = $request->brand;
        $product['sale'] = $request->sale ?? 0;
        // dd($product);

        $data = [];
        if ($request->hasFile('img')) {
            foreach ($request->file('img') as $file) {
                $image = Image::read($file);

                $fileName = $file->getClientOriginalName();
                $path = public_path('uploads/product/' . $fileName);
                $image->save($path);

                $fileName2 = "hinh50_" . $fileName;
                $path2 = public_path('uploads/product/' . $fileName2);
                $image->resize(50, 70)->save($path2);
                    
                $fileName3 = "hinh200_" . $fileName;
                $path3 = public_path('uploads/product/' . $fileName3);
                $image->resize(200, 300)->save($path3);

                $data[] = $fileName;
            }    
        }
        $product['image'] = json_encode($data);
    
        if (Product::create($product)) {
            return response()->json([
                'message' => 'Thêm thành công.',
                'data' => $product
            ]);
        } else {
            return response()->json([
                'message' => 'Có lỗi xảy ra, vui lòng thử lại.'
            ]);
        }
    }

    public function update(ProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $data['id_category'] = $request->category;
        $data['id_brand'] = $request->brand;
        $data = $request->all();
        // dd($data);
        $imgProduct = json_decode($product['image'], true) ?? [];
        $imgDelete = $data['imgDel'] ?? [];
        
        foreach ($imgProduct as $key => $value) {
            if (in_array($value, $imgDelete)) {
                unset($imgProduct[$key]);
            }
        }
        $imgProduct = array_values($imgProduct);
        if (!($request->hasFile('img'))) {
            $data['image'] = json_encode($imgProduct); 
        } else {
            $imgAdd = $request->file('img');
            if (count($imgProduct) + count($imgAdd) > 3) {
                return back()->with('error', 'Không được chọn nhiều hơn 3 ảnh! Vui lòng thử lại.');
            } else {
                $imgNew = [];
                foreach ($imgAdd as $file) {
                    $image = Image::read($file);

                    $fileName = $file->getClientOriginalName();
                    $path = public_path('uploads/product/' . $fileName);
                    $image->save($path);

                    $fileName2 = "hin50_" . $fileName;
                    $path2 = public_path('uploads/product/'. $fileName2);
                    $image->resize(50, 70)->save($path2);

                    $fileName3 = "hinh200_" . $fileName;
                    $path3 = public_path('uploads/product/' . $fileName3);
                    $image->resize(200, 300)->save($path3);

                    $imgNew[] = $fileName;
                }
                $imgUpdate = array_merge($imgProduct, $imgNew);
                $data['image'] = json_encode($imgUpdate);
            }
        }
        if ($product->update($data)) {
            return response()->json([
                'message' => 'Chỉnh sửa thành công.',
                'data' => $product
            ]);
        } else {
            return response()->json([
                'message' => 'Có lỗi xảy ra, vui lòng thử lại'
            ]);
        }
    }

    public function destroy($id)
    {   
        $product = Product::find($id);
        if ($product->delete()) {
            return response()->json([
                'message' => 'Xoá thành công.'
            ]);
        } else {
            return response()->json([
                'message' => 'Có lỗi xảy ra, vui lòng thử lại.'
            ]);
        }
    }
}
