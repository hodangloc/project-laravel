<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Http\Requests\frontend\ProductRequest;
use App\Models\Category;
use Intervention\Image\Laravel\Facades\Image;


class ProductController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;
        $products = Product::where('id_user', $userId)->get();

        return view('frontend.product.list', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();

        return view('frontend.product.add', compact('categories', 'brands'));
    }
    
    public function store(ProductRequest $request)
    {   
        $product = $request->all();
        $product['id_user'] = Auth::id();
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
        // dd($product);
        if (Product::create($product)) {
            return back()->with('success', 'Thêm thành công.');
        } else {
            return back()->with('error', 'Có lỗi xảy ra! Vui lòng thử lại.');
        }
    }

    public function edit($id)
    {
        $categories = Category::all();
        $brands = Brand::all();
        $status = Product::select('id', 'status')->get();
        $products = Product::where('id', $id)->get();

        return view('frontend.product.edit', compact('categories', 'brands', 'status', 'products'));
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
            return back()->with('success', 'Chỉnh sửa thành công.');
        } else {
            return back()->with('error', 'Có lỗi xảy ra! Vui lòng thử lại.');
        }
    }

    public function destroy($id)
    {   
        $product = Product::find($id);
        if ($product->delete()) {
            return back()->with('success', 'Xoá thành công.');
        } else {
            return back()->with('error', 'Có lỗi xảy ra! Vui lòng thử lại.');
        }
    }

    public function show()
    {
        $products = Product::orderBy('created_at', 'desc')->paginate(6);
        return view('frontend.home', compact('products'));
    }

    public function productDetail($id)
    {
        $product = Product::where('id', $id)->get();
        return view('frontend.product.detail', compact('product'));
    }

    public function addToCart(Request $request)
    {
        $idProduct = $request->id_product;
        $product = Product::findOrFail($idProduct);
        $product['qty'] = 1;
        $x = false;

        if (session()->has('cart')) {
            $cart = session()->get('cart');
            foreach ($cart as $key => $value) {
                if ($value['id'] == $idProduct) {
                    $cart[$key]['qty'] += 1;
                    $x = true;
                    session()->put('cart', $cart);
                }
            }
        } else {
            $cart = [];
        }
        if ($x == false) {
            $cart[] = $product;
            session()->put('cart', $cart);
        }
        $total = 0;
        if (session()->has('cart')) {
            $cart = session()->get('cart');
            foreach ($cart as $item) {
                $total += $item['qty'];
            }
        }
        echo $total;
    }

    public function cart()
    {
        if (session()->has('cart')) {
            $cart = session()->get('cart');
            // dd($cart);
        }
        return view('frontend.product.cart', compact('cart'));
    }

    public function addCart(Request $request)
    {
        $idProduct = $request->id_product;

        if (session()->has('cart')) {
            $cart = session()->get('cart');
            foreach ($cart as $key => $value) {
                if ($value['id'] == $idProduct) {
                    $cart[$key]['qty'] += 1;
                    break;
                }
            }
            session()->put('cart', $cart);
        }
    }

    public function delCart(Request $request)
    {
        $idProduct = $request->id_product;

        if (session()->has('cart')) {
            $cart = session()->get('cart');
            foreach ($cart as $key => $value) {
                if ($value['id'] == $idProduct) {
                    $cart[$key]['qty'] -= 1;
                    break;
                }
            }
            session()->put('cart', $cart);
        }
    }

    public function removeCart(Request $request)
    {
        $idProduct = $request->id_product;
    
        if (session()->has('cart')) {
            $cart = session()->get('cart');
            foreach ($cart as $key => $value) {
                if ($cart[$key]['id'] == $idProduct) {
                    unset($cart[$key]);
                    session()->put('cart', $cart);
                }
            }
        }
    }

    public function checkout()
    {
        $checkLogin = Auth::check();
        if (session()->has('cart')) {
            $product  = session()->get('cart');
        }
        return view('frontend.checkout', compact('checkLogin', 'product'));
    }
}
