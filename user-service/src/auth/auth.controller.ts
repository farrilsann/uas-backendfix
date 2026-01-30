import { Controller, Post, Body, Get } from '@nestjs/common';

@Controller('auth')
export class AuthController {

  // 👉 Test via browser
  @Get('health')
  health() {
    return {
      status: 'OK',
      service: 'Auth Service',
    };
  }

  // 👉 POST Register
  @Post('register')
  register(@Body() body: any) {
    return {
      status: 'success',
      message: 'User registered',
      data: body,
    };
  }

  // 👉 POST Login
  @Post('login')
  login(@Body() body: any) {
    return {
      status: 'success',
      message: 'Login success',
      data: body,
    };
  }
}
