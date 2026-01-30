import { Injectable } from '@nestjs/common';
import { RabbitSubscribe } from '@golevelup/nestjs-rabbitmq';

@Injectable()
export class AuthService {
  async register(dto: any) {
    return {
      userId: Date.now(),
      email: dto.email,
    };
  }

  login(dto: any) {
    return {
      message: 'Login berhasil',
      email: dto.email,
    };
  }

  @RabbitSubscribe({
    exchange: 'order_exchange',
    routingKey: 'order.created',
    queue: 'user_order_created_queue',
  })
  handleOrderCreated(msg: any) {
    console.log('📩 ORDER CREATED EVENT RECEIVED');
    console.log(msg);
  }
}
