import { Injectable } from '@nestjs/common';

@Injectable()
export class OrderService {
  createOrder(data: any) {
    return {
      orderId: Date.now(),
      userId: data.userId,
      ticket: data.ticket,
      status: 'ORDER CREATED',
    };
  }
}
