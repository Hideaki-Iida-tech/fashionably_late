<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;
use App\Http\Requests\Auth\LoginRequest as MyLoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // loginページの入力時に適用されるフォームリクエストをFortify既定のものから、自作のものへ差し替え
        $this->app->bind(\Laravel\Fortify\Http\Requests\LoginRequest::class, \App\Http\Requests\Auth\LoginRequest::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        /*Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });*/
        // 表示するregister画面の設定
        Fortify::registerView(function () {
            return view('auth.register');
        });
        // 表示するlogin画面の設定
        Fortify::loginView(function () {
            return view('auth.login');
        });
        // ログイン時のリトライを10回に制限
        RateLimiter::for('login', function (Request $request) {
            $email = (string)$request->email;
            return Limit::perMinute(10)->by($email . $request->ip());
        });
        // 自作のフォームリクエストをしようしたログイン認証処理
        Fortify::authenticateUsing(function (Request $request) {
            // 自作のフォームリクエストクラスのインスタンスを取得
            $loginReq = app(MyLoginRequest::class);
            // 自作のフォームリクエストに基づいてヴァリデーションを実施
            $request->validate($loginReq->rules(), $loginReq->messages());
            // usersテーブルから入力したemailと一致するレコードを取得
            $user = User::where('email', $request->input('email'))->first();

            //取得したmodelインストランスがnullではなく、usersテーブルのpasswordと入力したパスワードが一致すれば、取得したmodelインスタンスを返す
            if ($user && Hash::check($request->input('password'), $user->password)) {
                return $user;
            }
            // 該当するmodelインスタンスがない場合、nullを返す。
            return null;
        });
    }
}
