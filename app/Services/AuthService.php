<?php



namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{

  public function __construct(private UserRepository $userRepository)
  {
    $this->userRepository = $userRepository;
  }

    public function register(array $data)
    {
        try {

          $user = $this->userRepository->findByEmail($data['email']);
          if ($user) {
            throw new \Exception('User already exists');
          }
          $data['password'] = Hash::make($data['password']);

          $user = $this->userRepository->store($data);
          $token = JWTAuth::fromUser($user);

          return ['user' => $user, 'token' => $token];
        } catch (\Exception $e) {
          throw new \Exception($e->getMessage());
        }
    }

    public function login(array $data)
    {
        $email = $data['email'];
        $password = $data['password'];

        // Find user by email
        $user = User::where('email', $email)->first();

        if (!$user) {
            return null;
        }

        // Verify password
        if (!Hash::check($password, $user->password)) {
            return null;
        }

        // Generate JWT token
        $token = JWTAuth::fromUser($user);

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}