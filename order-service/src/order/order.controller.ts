import { Controller, Post, Body, Get } from '@nestjs/common';
import { PrismaService } from '../../prisma/prisma.service';
import { CreateOrderDto } from './dto/create-order.dto';

@Controller('orders')
export class OrderController {
  constructor(private prisma: PrismaService) {}

  @Get('health')
  health() {
    return {
      status: 'OK',
      service: 'Order Service',
    };
  }

  @Post()
  async createOrder(@Body() body: CreateOrderDto) {
    const order = await this.prisma.order.create({
      data: {
        userId: body.userId,
        concertId: body.concertId,
        quantity: body.quantity,
      },
    });

    return {
      status: 'success',
      data: order,
    };
  }
}
